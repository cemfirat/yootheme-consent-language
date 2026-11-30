#!/usr/bin/env python3
"""Build the installable plugin from an explicit allowlist (stdlib only)."""
import argparse
import hashlib
from pathlib import Path
import re
import zipfile

ROOT = Path(__file__).resolve().parents[1]
FILES = ("yootheme-consent-language.php", "README.md", "readme.txt", "LICENSE", "CONTRIBUTING.md", "docs/verification.md", "docs/github-settings.md", "languages/consent.json")


def build(output_dir):
    source = (ROOT / FILES[0]).read_text(encoding="utf-8")
    version = re.search(r"^ \* Version: (\d+\.\d+\.\d+)$", source, re.M).group(1)
    assert f"Stable tag: {version}\n" in (ROOT / "readme.txt").read_text(encoding="utf-8")
    output_dir.mkdir(parents=True, exist_ok=True)
    target = output_dir / f"yootheme-consent-language-{version}.zip"
    with zipfile.ZipFile(target, "w", compression=zipfile.ZIP_DEFLATED) as archive:
        for name in FILES:
            path = ROOT / name
            if path.is_symlink() or not path.is_file():
                raise ValueError(f"Not a regular release file: {name}")
            entry = zipfile.ZipInfo(f"yootheme-consent-language/{name}", date_time=(2026, 11, 30, 0, 0, 0))
            entry.compress_type = zipfile.ZIP_DEFLATED
            entry.create_system = 3
            entry.external_attr = 0o100644 << 16
            archive.writestr(entry, path.read_bytes())
    with zipfile.ZipFile(target) as archive:
        assert archive.testzip() is None
        assert archive.namelist() == [f"yootheme-consent-language/{name}" for name in FILES]
    digest = hashlib.sha256(target.read_bytes()).hexdigest()
    target.with_suffix(".zip.sha256").write_text(f"{digest}  {target.name}\n", encoding="ascii")
    print(f"{target}\nSHA256 {digest}")


if __name__ == "__main__":
    parser = argparse.ArgumentParser()
    parser.add_argument("--output-dir", type=Path, default=ROOT / "dist")
    build(parser.parse_args().output_dir.resolve())
