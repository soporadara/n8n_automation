<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$errors = [];
$checks = 0;

// 1. Validate JSON Schemas
$schemaFiles = glob($root . '/schemas/*.schema.json') ?: [];
if (count($schemaFiles) !== 3) {
    $errors[] = 'Expected 3 schema files in schemas/, found ' . count($schemaFiles);
}
foreach ($schemaFiles as $sf) {
    $checks++;
    $data = json_decode((string) file_get_contents($sf), true);
    if (! is_array($data)) {
        $errors[] = basename($sf) . ': invalid JSON (' . json_last_error_msg() . ')';
        continue;
    }
    if (($data['$schema'] ?? '') !== 'https://json-schema.org/draft/2020-12/schema') {
        $errors[] = basename($sf) . ': missing Draft 2020-12 $schema';
    }
    if (($data['additionalProperties'] ?? true) !== false) {
        $errors[] = basename($sf) . ': top-level additionalProperties must be false';
    }
}

// 2. Validate ImpossibleMachinery n8n workflows
$wfFiles = glob($root . '/All_update/kiuq-n8n/workflows/impossible-machinery/*.json') ?: [];
if (count($wfFiles) !== 6) {
    $errors[] = 'Expected 6 workflow JSONs in workflows/impossible-machinery/, found ' . count($wfFiles);
}

$secretPattern = '/(AQ\.Ab8RN6|AIzaSy[A-Za-z0-9_-]{20,}|ghp_[A-Za-z0-9]{20,}|xoxb-[A-Za-z0-9-]{20,})/';

foreach ($wfFiles as $wf) {
    $checks++;
    $raw = (string) file_get_contents($wf);
    if (preg_match($secretPattern, $raw)) {
        $errors[] = basename($wf) . ': potential hardcoded secret found';
    }
    $j = json_decode($raw, true);
    if (! is_array($j)) {
        $errors[] = basename($wf) . ': invalid JSON (' . json_last_error_msg() . ')';
        continue;
    }
    if (($j['settings']['timezone'] ?? '') !== 'Asia/Phnom_Penh') {
        $errors[] = basename($wf) . ': settings.timezone must be Asia/Phnom_Penh';
    }
    $nodeNames = [];
    foreach (($j['nodes'] ?? []) as $n) {
        $nodeNames[$n['name']] = true;
        if (($n['type'] ?? '') === 'n8n-nodes-base.scheduleTrigger') {
            $expr = $n['parameters']['rule']['interval'][0]['expression'] ?? '';
            if (! preg_match('/^0 19 \* \* (\*|0)$/', $expr)) {
                $errors[] = basename($wf) . ': scheduleTrigger must be pinned to 19:00 (got: ' . $expr . ')';
            }
        }
        if (($n['type'] ?? '') === 'n8n-nodes-base.code' && isset($n['parameters']['jsCode'])) {
            $tmp = tempnam(sys_get_temp_dir(), 'n8n_js_') . '.js';
            // Wrap in async function because n8n Code nodes allow top-level return
            file_put_contents($tmp, "async function __n8n() {\n" . $n['parameters']['jsCode'] . "\n}\n");
            $out = [];
            $rc = 0;
            exec('node --check ' . escapeshellarg($tmp) . ' 2>&1', $out, $rc);
            @unlink($tmp);
            if ($rc !== 0) {
                $errors[] = basename($wf) . ' [' . $n['name'] . ']: JS syntax error: ' . implode(' ', $out);
            }
        }
    }
    // Verify all connection endpoints exist
    foreach (($j['connections'] ?? []) as $src => $cfg) {
        if (! isset($nodeNames[$src])) {
            $errors[] = basename($wf) . ': connection source missing node "' . $src . '"';
        }
        foreach (($cfg['main'] ?? []) as $branch) {
            foreach ($branch as $edge) {
                if (! isset($nodeNames[$edge['node'] ?? ''])) {
                    $errors[] = basename($wf) . ': connection target missing node "' . ($edge['node'] ?? '') . '"';
                }
            }
        }
    }
}

if (! empty($errors)) {
    fwrite(STDERR, "VALIDATION FAILED (" . count($errors) . " issues):\n - " . implode("\n - ", $errors) . "\n");
    exit(1);
}

echo "OK: Validated {$checks} schema & workflow files (all JSON valid, Asia/Phnom_Penh 19:00 pinned, all Code nodes pass node --check, all edges intact, zero secrets).\n";
