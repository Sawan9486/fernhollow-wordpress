#!/usr/bin/env bash
# Starts WordPress on http://127.0.0.1:9400 with the theme and the demo content.
# Every start is a fresh site. Stop it with Ctrl+C when you're not using it.
set -euo pipefail
cd "$(dirname "$0")/.."
exec pnpm exec wp-playground-cli server \
	--port=9400 \
	--workers=2 \
	--mount=./themes/fernhollow:/wordpress/wp-content/themes/fernhollow \
	--mount=./plugins/fernhollow-clinic:/wordpress/wp-content/plugins/fernhollow-clinic \
	--mount=./demo:/demo \
	--define-bool WP_DEBUG true \
	--define-bool WP_DEBUG_LOG true \
	--define-bool WP_DEBUG_DISPLAY false \
	--blueprint=demo/blueprint.json
