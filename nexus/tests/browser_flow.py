"""Optional browser tests. Install Playwright for Python and its Chromium browser."""
import os
from pathlib import Path
import socket
import subprocess
import time
from urllib.request import urlopen
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parents[1]

def main():
    with socket.socket() as sock:
        sock.bind(("127.0.0.1", 0))
        port = sock.getsockname()[1]
    origin = f"http://127.0.0.1:{port}"
    env = dict(os.environ, PORT=str(port), NEXUS_ORIGIN=origin, NODE_ENV="test")
    process = subprocess.Popen(["node", "bin/demo.mjs"], cwd=ROOT, env=env)
    try:
        for _ in range(100):
            try:
                with urlopen(origin + "/health/ready", timeout=1):
                    break
            except OSError:
                time.sleep(0.05)
        with sync_playwright() as playwright:
            browser = playwright.chromium.launch(executable_path=os.environ.get("CHROMIUM_PATH"))
            page = browser.new_page(viewport={"width": 1440, "height": 980})
            errors = []
            page.on("pageerror", lambda err: errors.append(str(err)))
            page.goto(origin)
            page.evaluate((ROOT / "tests/browser-cases.js").read_text())
            page.wait_for_function("window.nexusTest?.done", timeout=120000)
            report = page.evaluate("window.nexusTest")
            assert not report["error"], report["error"]
            assert not errors, errors
            page.set_viewport_size({"width": 390, "height": 844})
            page.get_by_role("button", name="Open menu").click()
            page.get_by_role("link", name="Capability network").click()
            page.get_by_role("button", name="العربية").click()
            assert page.locator("html").get_attribute("dir") == "rtl"
            assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1")
            print(f"{len(report['passed'])} desktop checks and mobile RTL navigation passed")
            browser.close()
    finally:
        process.terminate()
        process.wait(timeout=10)

if __name__ == "__main__":
    main()

