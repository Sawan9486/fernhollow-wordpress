#!/usr/bin/env python3
"""Packs the theme, the plugin and the demo content as ZIPs in site/playground/,
where the static copy offers them.

  fernhollow.zip          Appearance, Themes, Add, Upload
  fernhollow-clinic.zip   Plugins, Add, Upload
  fernhollow-demo.zip     A finished site for WordPress Playground: a blueprint with
                          the two ZIPs above, the photos and the script that fills it

scripts/package.py --check writes nothing. It stops if the ZIPs there are out of date.
"""
import io
import json
import pathlib
import sys
import zipfile

root = pathlib.Path(__file__).resolve().parent.parent
out = root / "site/playground"


def add(archive, name, data):
    entry = zipfile.ZipInfo(name, (2026, 1, 1, 0, 0, 0))
    entry.compress_type = zipfile.ZIP_DEFLATED
    entry.external_attr = 0o644 << 16
    archive.writestr(entry, data)


def pack(folder, prefix, licence=False):
    data = io.BytesIO()
    with zipfile.ZipFile(data, "w") as archive:
        for file in sorted(folder.rglob("*")):
            if file.is_file() and not file.name.startswith("."):
                add(archive, prefix + file.relative_to(folder).as_posix(), file.read_bytes())
        if licence:
            add(archive, prefix + "LICENSE", (root / "LICENSE").read_bytes())
    return data.getvalue()


theme = pack(root / "themes/fernhollow", "fernhollow/", licence=True)
plugin = pack(root / "plugins/fernhollow-clinic", "fernhollow-clinic/", licence=True)
demo = pack(root / "demo", "")

blueprint = {
    "$schema": "https://playground.wordpress.net/blueprint-schema.json",
    "landingPage": "/",
    "preferredVersions": {"php": "8.3", "wp": "7.2"},
    "features": {"networking": False},
    "login": True,
    "steps": [
        {"step": "installTheme", "themeData": {"resource": "bundled", "path": "/fernhollow.zip"}, "options": {"activate": True}},
        {"step": "installPlugin", "pluginData": {"resource": "bundled", "path": "/fernhollow-clinic.zip"}, "options": {"activate": True}},
        {"step": "mkdir", "path": "/tmp/fernhollow-demo"},
        {"step": "unzip", "zipFile": {"resource": "bundled", "path": "/content.zip"}, "extractToPath": "/tmp/fernhollow-demo"},
        {"step": "runPHP", "code": "<?php require '/wordpress/wp-load.php'; require '/tmp/fernhollow-demo/seed.php'; wp_mkdir_p( WPMU_PLUGIN_DIR ); copy( '/tmp/fernhollow-demo/playground-notice.php', WPMU_PLUGIN_DIR . '/playground-notice.php' );"},
    ],
}

bundle = io.BytesIO()
with zipfile.ZipFile(bundle, "w") as archive:
    add(archive, "blueprint.json", json.dumps(blueprint, indent="\t"))
    add(archive, "fernhollow.zip", theme)
    add(archive, "fernhollow-clinic.zip", plugin)
    add(archive, "content.zip", demo)



def unpacked(data):
    """What is in a ZIP, and in the ZIPs inside it. Two machines may compress differently."""
    with zipfile.ZipFile(io.BytesIO(data)) as archive:
        return {name: unpacked(archive.read(name)) if name.endswith(".zip") else archive.read(name) for name in archive.namelist()}


for name, data in {"fernhollow.zip": theme, "fernhollow-clinic.zip": plugin, "fernhollow-demo.zip": bundle.getvalue()}.items():
    file = out / name
    if "--check" in sys.argv:
        if not file.exists() or unpacked(file.read_bytes()) != unpacked(data):
            sys.exit(f"{name} is out of date. Run scripts/package.py.")
        print(f"{name} is up to date")
    else:
        out.mkdir(parents=True, exist_ok=True)
        file.write_bytes(data)
        print(f"site/playground/{name}  {len(data) / 1024:,.0f} KB")
