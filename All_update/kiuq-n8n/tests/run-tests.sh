#!/usr/bin/env bash
# Usage: ./tests/run-tests.sh [webhook|webhook-test]   (activate workflows first for "webhook")
MODE=${1:-webhook}; BASE=http://localhost:5678/$MODE; H='x-webhook-secret: local-secret'
cd "$(dirname "$0")"
echo "== product launch";   curl -s -X POST $BASE/new-product -H "$H" -H 'content-type: application/json' -d @new-product.json; echo
echo "== normal message";   curl -s -X POST $BASE/inbox-message -H "$H" -H 'content-type: application/json' -d @inbox-normal.json; echo
echo "== complaint message"; curl -s -X POST $BASE/inbox-message -H "$H" -H 'content-type: application/json' -d @inbox-complaint.json; echo
echo; echo "Now run:  docker compose -f docker-compose.local.yml logs mock --tail 40"
