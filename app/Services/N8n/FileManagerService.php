<?php

namespace App\Services\N8n;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Real OS-grade Sandboxed File Manager Service for `public/generated-websites/`.
 * Supports: Create Folder, Create File, Upload, Edit, Rename, Copy, Cut/Move, Duplicate, Delete,
 * and automatic `manifest.json` + `.zip` synchronization across `/framework` and `/wordpress`.
 */
class FileManagerService
{
    public function __construct(
        private readonly AiWebsiteBuilderService $builder
    ) {}

    /**
     * Return full enriched sites list including BOTH files AND empty subdirectories (`dirs`)
     * so macOS Finder displays newly created empty folders immediately.
     */
    public function listSitesTree(): array
    {
        $sites = $this->builder->listGeneratedWebsites();
        return array_map(function (array $s): array {
            $slug = (string) ($s['slug'] ?? '');
            $group = (string) ($s['folder_group'] ?? 'framework');
            $root = $this->resolveSiteRoot($slug);
            $rawFiles = $this->builder->listSiteFiles($slug);
            $files = array_map(function (array $f) use ($group, $slug): array {
                $ext = strtolower((string) ($f['ext'] ?? 'txt'));
                $size = (int) ($f['size'] ?? 0);
                $f['size_human'] = $this->formatBytes($size);
                $f['is_image'] = in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg', 'ico'], true);
                $f['url'] = '/generated-websites/' . $group . '/' . $slug . '/' . ltrim((string) $f['path'], '/');
                return $f;
            }, $rawFiles);

            $dirs = [];
            if ($root && is_dir($root)) {
                $it = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
                    \RecursiveIteratorIterator::SELF_FIRST
                );
                foreach ($it as $entry) {
                    if (! $entry->isDir()) {
                        continue;
                    }
                    $rel = ltrim(str_replace('\\', '/', substr($entry->getPathname(), strlen($root))), '/');
                    if ($rel === '' || str_contains($rel, 'node_modules') || str_starts_with($rel, '.')) {
                        continue;
                    }
                    $dirs[] = $rel;
                }
                sort($dirs);
            }

            $s['files'] = $files;
            $s['dirs'] = array_values(array_unique($dirs));
            $s['files_count'] = count($files);
            return $s;
        }, $sites);
    }

    /**
     * Create a new folder either inside a website (nested dir) OR inside `/framework` / `/wordpress` (new blank site).
     */
    public function createFolder(string $group, ?string $siteSlug, string $folderName, string $currentSubdir = ''): array
    {
        $group = $group === 'wordpress' ? 'wordpress' : 'framework';
        $cleanName = $this->sanitizeSegment($folderName);
        if ($cleanName === '') {
            return ['ok' => false, 'message' => 'Invalid folder name. Use letters, numbers, dashes, or underscores.'];
        }

        // Case A: Creating a new website folder directly inside /framework or /wordpress
        if (! $siteSlug) {
            $slug = Str::slug($cleanName);
            if ($slug === '') {
                return ['ok' => false, 'message' => 'Invalid website folder name.'];
            }
            $baseDir = public_path('generated-websites/' . $group);
            File::ensureDirectoryExists($baseDir);
            $target = $baseDir . '/' . $slug;
            if (is_dir($target)) {
                return ['ok' => false, 'message' => "Folder /{$group}/{$slug} already exists."];
            }

            File::ensureDirectoryExists($target . '/assets');
            File::ensureDirectoryExists($target . '/database');

            $brand = Str::headline($slug);
            $domain = $slug . '.local';
            File::put($target . '/index.html', "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"UTF-8\">\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n  <title>{$brand}</title>\n</head>\n<body style=\"font-family:system-ui,sans-serif;padding:48px;\">\n  <h1>{$brand}</h1>\n  <p>Created in KIUQ macOS Finder File Manager.</p>\n</body>\n</html>\n");
            File::put($target . '/database/schema.sql', "-- {$brand} ({$domain}) SQL Schema\nCREATE TABLE IF NOT EXISTS products (\n  id INT AUTO_INCREMENT PRIMARY KEY,\n  sku VARCHAR(64) NOT NULL,\n  title VARCHAR(255) NOT NULL,\n  price DECIMAL(10,2) DEFAULT 0.00\n);\n");

            $manifest = [
                'slug'           => $slug,
                'brand_name'     => $brand,
                'domain'         => $domain,
                'website_class'  => 'Class 1',
                'stack'          => $group,
                'folder_group'   => $group,
                'site_mode'      => 'ecommerce',
                'ecwid_store_id' => AiWebsiteBuilderService::DEFAULT_ECWID_STORE_ID,
                'preview_url'    => "/generated-websites/{$group}/{$slug}/index.html",
                'download_url'   => "/n8n/websites/{$slug}/download",
                'built_at'       => now('Asia/Phnom_Penh')->toDateTimeString(),
            ];
            File::put($target . '/manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            $this->rebuildSiteZip($slug);

            return ['ok' => true, 'message' => "Created website folder /{$group}/{$slug}", 'slug' => $slug];
        }

        // Case B: Creating a subfolder inside an existing website
        $root = $this->resolveSiteRoot($siteSlug);
        if (! $root) {
            return ['ok' => false, 'message' => 'Target website not found.'];
        }
        $rel = $this->joinRel($currentSubdir, $cleanName);
        if (! $this->isSafeRelPath($rel)) {
            return ['ok' => false, 'message' => 'Invalid folder path.'];
        }
        $target = $root . '/' . $rel;
        if (is_dir($target) || is_file($target)) {
            return ['ok' => false, 'message' => "Already exists: {$rel}"];
        }

        File::ensureDirectoryExists($target);
        return ['ok' => true, 'message' => "Created folder /{$rel}", 'path' => $rel];
    }

    /**
     * Create a new file inside a website with optional starter template.
     */
    public function createFile(string $siteSlug, string $fileName, string $currentSubdir = '', string $content = ''): array
    {
        $root = $this->resolveSiteRoot($siteSlug);
        if (! $root) {
            return ['ok' => false, 'message' => 'Target website not found.'];
        }
        $cleanInput = ltrim(str_replace('\\', '/', trim($fileName)), '/');
        $rel = str_contains($cleanInput, '/') ? $cleanInput : $this->joinRel($currentSubdir, $cleanInput);
        if (! $this->isSafeRelPath($rel)) {
            return ['ok' => false, 'message' => 'Invalid file name. Use letters, numbers, dots, dashes, underscores.'];
        }

        $target = $root . '/' . $rel;
        if (file_exists($target)) {
            return ['ok' => false, 'message' => "File already exists: {$rel}"];
        }

        if ($content === '') {
            $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
            $base = pathinfo($rel, PATHINFO_FILENAME);
            $content = match ($ext) {
                'html', 'htm' => "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"UTF-8\">\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n  <title>" . Str::headline($base) . "</title>\n</head>\n<body>\n  <main>\n    <h1>" . Str::headline($base) . "</h1>\n  </main>\n</body>\n</html>\n",
                'css'         => "/* {$rel} */\n:root {\n  --accent: #ef4444;\n}\n",
                'js', 'jsx'   => "// {$rel}\nconsole.log('Loaded {$rel}');\n",
                'php'         => "<?php\n// {$rel}\n",
                'sql'         => "-- {$rel}\n",
                'json'        => "{\n  \"name\": \"{$base}\"\n}\n",
                default       => '',
            };
        }

        $ok = $this->builder->createSiteFile($siteSlug, $rel, $content);
        if (! $ok) {
            return ['ok' => false, 'message' => 'Could not create file.'];
        }
        return ['ok' => true, 'message' => "Created {$rel}", 'path' => $rel];
    }

    /**
     * Rename a file, subfolder, OR entire website folder.
     */
    public function renamePath(string $kind, string $group, string $siteSlug, string $oldPath, string $newName): array
    {
        $cleanName = $this->sanitizeSegment($newName);
        if ($cleanName === '') {
            return ['ok' => false, 'message' => 'Invalid new name.'];
        }

        // Rename entire website folder
        if ($kind === 'site') {
            $newSlug = Str::slug($cleanName);
            if ($newSlug === '') {
                return ['ok' => false, 'message' => 'Invalid website folder name.'];
            }
            $root = $this->resolveSiteRoot($siteSlug);
            if (! $root) {
                return ['ok' => false, 'message' => 'Website folder not found.'];
            }
            $parent = dirname($root);
            $newDir = $parent . '/' . $newSlug;
            if (file_exists($newDir)) {
                return ['ok' => false, 'message' => "A website named '{$newSlug}' already exists."];
            }
            if (! @rename($root, $newDir)) {
                return ['ok' => false, 'message' => 'Could not rename website folder.'];
            }
            $actualGroup = basename($parent) === 'wordpress' ? 'wordpress' : 'framework';
            $this->syncManifestSlug($newDir, $newSlug, $actualGroup);
            $this->rebuildSiteZip($newSlug);
            return ['ok' => true, 'message' => "Renamed {$siteSlug} → {$newSlug}", 'new_slug' => $newSlug];
        }

        // Rename file or nested folder inside a website
        $root = $this->resolveSiteRoot($siteSlug);
        if (! $root || ! $this->isSafeRelPath($oldPath)) {
            return ['ok' => false, 'message' => 'Source item not found.'];
        }
        $srcFull = realpath($root . '/' . $oldPath);
        if (! $srcFull || ! str_starts_with($srcFull, $root . DIRECTORY_SEPARATOR)) {
            return ['ok' => false, 'message' => 'Source item outside workspace.'];
        }

        $parentRel = dirname($oldPath) === '.' ? '' : dirname($oldPath);
        $newRel = $this->joinRel($parentRel, $cleanName);
        $dstFull = $root . '/' . $newRel;
        if (file_exists($dstFull)) {
            return ['ok' => false, 'message' => "Already exists: {$newRel}"];
        }

        if (! @rename($srcFull, $dstFull)) {
            return ['ok' => false, 'message' => 'Rename failed.'];
        }
        $this->rebuildSiteZip($siteSlug);
        return ['ok' => true, 'message' => "Renamed to {$cleanName}", 'new_path' => $newRel];
    }

    /**
     * Copy OR Duplicate a file, subfolder, OR entire website folder (supports pasting across different folders/sites!).
     */
    public function copyPath(
        string $srcKind,
        string $srcGroup,
        string $srcSite,
        string $srcPath,
        string $destGroup,
        ?string $destSite,
        string $destDir = '',
        bool $isDuplicate = false
    ): array {
        // Copy / Duplicate entire website folder
        if ($srcKind === 'site') {
            $srcRoot = $this->resolveSiteRoot($srcSite);
            if (! $srcRoot) {
                return ['ok' => false, 'message' => 'Source website not found.'];
            }
            $targetGroup = $destGroup === 'wordpress' ? 'wordpress' : 'framework';
            $targetParent = public_path('generated-websites/' . $targetGroup);
            File::ensureDirectoryExists($targetParent);

            $candidate = $srcSite . '-copy';
            $n = 2;
            while (file_exists($targetParent . '/' . $candidate)) {
                $candidate = $srcSite . '-copy-' . $n++;
            }
            $dstRoot = $targetParent . '/' . $candidate;
            if (! File::copyDirectory($srcRoot, $dstRoot)) {
                return ['ok' => false, 'message' => 'Could not copy website folder.'];
            }
            $this->syncManifestSlug($dstRoot, $candidate, $targetGroup);
            $this->rebuildSiteZip($candidate);
            return ['ok' => true, 'message' => "Copied {$srcSite} → /{$targetGroup}/{$candidate}", 'slug' => $candidate];
        }

        // Copy / Duplicate file or subfolder
        $srcRoot = $this->resolveSiteRoot($srcSite);
        $dstSiteSlug = $destSite ?: $srcSite;
        $dstRoot = $this->resolveSiteRoot($dstSiteSlug);
        if (! $srcRoot || ! $dstRoot || ! $this->isSafeRelPath($srcPath)) {
            return ['ok' => false, 'message' => 'Source or destination not found.'];
        }

        $srcFull = realpath($srcRoot . '/' . $srcPath);
        if (! $srcFull || ! str_starts_with($srcFull, $srcRoot . DIRECTORY_SEPARATOR)) {
            return ['ok' => false, 'message' => 'Invalid source path.'];
        }

        $targetDirRel = $isDuplicate
            ? (dirname($srcPath) === '.' ? '' : dirname($srcPath))
            : ltrim(str_replace('\\', '/', trim($destDir)), '/');
        if ($targetDirRel !== '' && ! $this->isSafeRelPath($targetDirRel)) {
            return ['ok' => false, 'message' => 'Invalid destination directory.'];
        }

        $baseName = basename($srcPath);
        $dstRel = $this->uniqueTargetRel($dstRoot, $targetDirRel, $baseName, is_dir($srcFull));
        $dstFull = $dstRoot . '/' . $dstRel;

        // Prevent copying a directory inside itself
        if (is_dir($srcFull) && str_starts_with($dstFull . DIRECTORY_SEPARATOR, $srcFull . DIRECTORY_SEPARATOR)) {
            return ['ok' => false, 'message' => 'Cannot copy a folder into itself.'];
        }

        File::ensureDirectoryExists(dirname($dstFull));
        $ok = is_dir($srcFull)
            ? File::copyDirectory($srcFull, $dstFull)
            : File::copy($srcFull, $dstFull);

        if (! $ok) {
            return ['ok' => false, 'message' => 'Copy operation failed.'];
        }

        $this->rebuildSiteZip($dstSiteSlug);
        return ['ok' => true, 'message' => "Copied to {$dstSiteSlug}/{$dstRel}", 'path' => $dstRel];
    }

    /**
     * Move (Cut & Paste) a file, subfolder, OR entire website folder (e.g. between /framework & /wordpress).
     */
    public function movePath(
        string $srcKind,
        string $srcGroup,
        string $srcSite,
        string $srcPath,
        string $destGroup,
        ?string $destSite,
        string $destDir = ''
    ): array {
        // Move entire website between /framework and /wordpress
        if ($srcKind === 'site') {
            $srcRoot = $this->resolveSiteRoot($srcSite);
            if (! $srcRoot) {
                return ['ok' => false, 'message' => 'Source website not found.'];
            }
            $targetGroup = $destGroup === 'wordpress' ? 'wordpress' : 'framework';
            $targetParent = public_path('generated-websites/' . $targetGroup);
            File::ensureDirectoryExists($targetParent);

            $dstRoot = $targetParent . '/' . $srcSite;
            if (realpath($srcRoot) === realpath($dstRoot)) {
                return ['ok' => false, 'message' => "{$srcSite} is already in /{$targetGroup}."];
            }
            if (file_exists($dstRoot)) {
                return ['ok' => false, 'message' => "Target /{$targetGroup}/{$srcSite} already exists."];
            }
            if (! @rename($srcRoot, $dstRoot)) {
                return ['ok' => false, 'message' => 'Could not move website folder.'];
            }
            $this->syncManifestSlug($dstRoot, $srcSite, $targetGroup);
            $this->rebuildSiteZip($srcSite);
            return ['ok' => true, 'message' => "Moved {$srcSite} → /{$targetGroup}/{$srcSite}", 'slug' => $srcSite];
        }

        // Move file or subfolder
        $srcRoot = $this->resolveSiteRoot($srcSite);
        $dstSiteSlug = $destSite ?: $srcSite;
        $dstRoot = $this->resolveSiteRoot($dstSiteSlug);
        if (! $srcRoot || ! $dstRoot || ! $this->isSafeRelPath($srcPath)) {
            return ['ok' => false, 'message' => 'Source or destination not found.'];
        }

        $srcFull = realpath($srcRoot . '/' . $srcPath);
        if (! $srcFull || ! str_starts_with($srcFull, $srcRoot . DIRECTORY_SEPARATOR)) {
            return ['ok' => false, 'message' => 'Invalid source path.'];
        }

        $targetDirRel = ltrim(str_replace('\\', '/', trim($destDir)), '/');
        if ($targetDirRel !== '' && ! $this->isSafeRelPath($targetDirRel)) {
            return ['ok' => false, 'message' => 'Invalid destination directory.'];
        }

        $dstRel = $this->uniqueTargetRel($dstRoot, $targetDirRel, basename($srcPath), is_dir($srcFull));
        $dstFull = $dstRoot . '/' . $dstRel;

        if (is_dir($srcFull) && str_starts_with($dstFull . DIRECTORY_SEPARATOR, $srcFull . DIRECTORY_SEPARATOR)) {
            return ['ok' => false, 'message' => 'Cannot move a folder into itself.'];
        }

        File::ensureDirectoryExists(dirname($dstFull));
        if (! @rename($srcFull, $dstFull)) {
            return ['ok' => false, 'message' => 'Move failed.'];
        }

        $this->rebuildSiteZip($srcSite);
        if ($dstSiteSlug !== $srcSite) {
            $this->rebuildSiteZip($dstSiteSlug);
        }
        return ['ok' => true, 'message' => "Moved to {$dstSiteSlug}/{$dstRel}", 'path' => $dstRel];
    }

    /**
     * Delete a file, subfolder (recursively), OR entire website folder safely.
     */
    public function deletePath(string $kind, string $group, string $siteSlug, string $relativePath = ''): array
    {
        if ($kind === 'site') {
            $root = $this->resolveSiteRoot($siteSlug);
            if (! $root) {
                return ['ok' => false, 'message' => 'Website folder not found.'];
            }
            $baseReal = realpath(public_path('generated-websites'));
            if (! $baseReal || ! str_starts_with($root, $baseReal . DIRECTORY_SEPARATOR)) {
                return ['ok' => false, 'message' => 'Refused unsafe delete path.'];
            }
            File::deleteDirectory($root);
            return ['ok' => true, 'message' => "Deleted website folder {$siteSlug}"];
        }

        $root = $this->resolveSiteRoot($siteSlug);
        if (! $root || ! $this->isSafeRelPath($relativePath)) {
            return ['ok' => false, 'message' => 'Item not found.'];
        }
        $full = realpath($root . '/' . $relativePath);
        if (! $full || ! str_starts_with($full, $root . DIRECTORY_SEPARATOR)) {
            return ['ok' => false, 'message' => 'Refused unsafe delete path.'];
        }

        if (is_dir($full)) {
            File::deleteDirectory($full);
        } else {
            File::delete($full);
        }
        $this->rebuildSiteZip($siteSlug);
        return ['ok' => true, 'message' => "Deleted {$relativePath}"];
    }

    /**
     * Upload one or more local files into a website folder.
     *
     * @param UploadedFile[] $files
     */
    public function uploadFiles(string $siteSlug, string $destDir, array $files): array
    {
        $root = $this->resolveSiteRoot($siteSlug);
        if (! $root) {
            return ['ok' => false, 'message' => 'Open a website folder first before uploading files.'];
        }

        $cleanDir = ltrim(str_replace('\\', '/', trim($destDir)), '/');
        if ($cleanDir !== '' && ! $this->isSafeRelPath($cleanDir)) {
            return ['ok' => false, 'message' => 'Invalid destination directory.'];
        }

        $targetDir = $cleanDir !== '' ? ($root . '/' . $cleanDir) : $root;
        File::ensureDirectoryExists($targetDir);

        $allowedExt = ['html', 'htm', 'css', 'js', 'jsx', 'ts', 'tsx', 'php', 'sql', 'json', 'md', 'txt', 'xml', 'svg', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'ico', 'mp4', 'webm', 'pdf', 'woff', 'woff2', 'csv', 'yml', 'yaml', 'sh'];
        $saved = [];

        foreach ($files as $f) {
            if (! ($f instanceof UploadedFile) || ! $f->isValid()) {
                continue;
            }
            $orig = $this->sanitizeSegment($f->getClientOriginalName());
            if ($orig === '') {
                continue;
            }
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            if ($ext !== '' && ! in_array($ext, $allowedExt, true)) {
                continue;
            }
            $f->move($targetDir, $orig);
            $saved[] = $this->joinRel($cleanDir, $orig);
        }

        if (empty($saved)) {
            return ['ok' => false, 'message' => 'No valid files were uploaded.'];
        }

        $this->rebuildSiteZip($siteSlug);
        return ['ok' => true, 'message' => 'Uploaded ' . count($saved) . ' file(s)', 'paths' => $saved];
    }

    private function resolveSiteRoot(string $slug): ?string
    {
        $rel = $this->builder->resolveSiteRelativeDir($slug);
        if (! $rel) {
            return null;
        }
        $full = realpath(public_path('generated-websites/' . $rel));
        $base = realpath(public_path('generated-websites'));
        if (! $full || ! $base || ! str_starts_with($full, $base . DIRECTORY_SEPARATOR)) {
            return null;
        }
        return $full;
    }

    private function syncManifestSlug(string $dir, string $slug, string $group): void
    {
        $manifestPath = $dir . '/manifest.json';
        $manifest = File::exists($manifestPath)
            ? (json_decode((string) File::get($manifestPath), true) ?: [])
            : [];
        $manifest['slug'] = $slug;
        $manifest['folder_group'] = $group;
        $manifest['stack'] = $group;
        $manifest['preview_url'] = "/generated-websites/{$group}/{$slug}/index.html";
        $manifest['download_url'] = "/n8n/websites/{$slug}/download";
        if (empty($manifest['brand_name'])) {
            $manifest['brand_name'] = Str::headline($slug);
        }
        if (empty($manifest['domain'])) {
            $manifest['domain'] = $slug . '.local';
        }
        File::put($manifestPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function rebuildSiteZip(string $slug): void
    {
        try {
            $this->builder->ensureSiteZipPath($slug);
        } catch (\Throwable) {
            // non-fatal
        }
    }

    private function sanitizeSegment(string $name): string
    {
        $clean = trim(str_replace(['\\', '/', '..'], '', $name));
        $clean = preg_replace('/[^A-Za-z0-9._\s-]/', '', $clean) ?? '';
        return trim($clean);
    }

    private function isSafeRelPath(string $rel): bool
    {
        $clean = ltrim(str_replace('\\', '/', trim($rel)), '/');
        return $clean !== ''
            && ! str_contains($clean, '..')
            && ! str_starts_with($clean, '/')
            && preg_match('/^[A-Za-z0-9._\s\/-]+$/', $clean) === 1;
    }

    private function joinRel(string $dir, string $name): string
    {
        $d = trim(str_replace('\\', '/', $dir), '/');
        $n = trim(str_replace('\\', '/', $name), '/');
        return $d === '' ? $n : ($d . '/' . $n);
    }

    private function uniqueTargetRel(string $root, string $dirRel, string $baseName, bool $isDir): string
    {
        $rel = $this->joinRel($dirRel, $baseName);
        if (! file_exists($root . '/' . $rel)) {
            return $rel;
        }
        $stem = $isDir ? $baseName : pathinfo($baseName, PATHINFO_FILENAME);
        $ext = $isDir ? '' : (string) pathinfo($baseName, PATHINFO_EXTENSION);
        $suffix = $ext !== '' ? '.' . $ext : '';

        $candidate = $stem . '-copy' . $suffix;
        $n = 2;
        while (file_exists($root . '/' . $this->joinRel($dirRel, $candidate))) {
            $candidate = $stem . '-copy-' . $n++ . $suffix;
        }
        return $this->joinRel($dirRel, $candidate);
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
