"""Exercise the generated Nuxt marketplace against deterministic API fixtures."""
import contextlib
import functools
import json
import os
import re
import threading
from http.server import SimpleHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path
from urllib.parse import parse_qs, urlparse

from playwright.sync_api import expect, sync_playwright

ROOT = Path(__file__).resolve().parents[1]
DIST = ROOT / "frontend" / "dist"


class Site(SimpleHTTPRequestHandler):
    def log_message(self, *args):
        pass


@contextlib.contextmanager
def serve():
    handler = functools.partial(Site, directory=str(DIST))
    server = ThreadingHTTPServer(("127.0.0.1", 0), handler)
    thread = threading.Thread(target=server.serve_forever, daemon=True)
    thread.start()
    try:
        yield f"http://127.0.0.1:{server.server_port}"
    finally:
        server.shutdown()
        server.server_close()


def run():
    assert (DIST / "index.html").is_file(), "Generate frontend/dist first"
    completed = []
    def screenshot(page, name):
        target = os.environ.get("SILKY_SCREENSHOTS_DIR")
        if target:
            Path(target).mkdir(parents=True, exist_ok=True)
            page.screenshot(path=str(Path(target) / (name + ".png")), animations="disabled")
    with serve() as origin, sync_playwright() as p:
        browser = p.chromium.launch(executable_path=os.environ.get("CHROMIUM_PATH"))
        profile = {"id": 10, "name": "Silky QA", "company": {"id": 14, "name": "Sample Company"}}

        def session(role=None, mobile=False, arabic=False):
            ctx = browser.new_context(viewport={"width": 390 if mobile else 1440, "height": 900})
            storage = {"lang": "ar-SA" if arabic else "en-GB"}
            if role:
                storage.update(token="local-browser-fixture", companyID="14", userID="10", companyType=role)
            ctx.add_init_script("Object.entries(" + json.dumps(storage) + ").forEach(([k,v])=>localStorage.setItem(k,v));")
            page = ctx.new_page()
            errors = []
            page.on("pageerror", lambda e: errors.append(str(e)))
            seen = []

            def route(r):
                url = urlparse(r.request.url)
                path = url.path
                if path == "/env.js":
                    return r.fulfill(content_type="application/javascript",body="window.__ENV={VUE_APP_BASE_URL:'http://127.0.0.1:8599'}")
                if "/api/" in path or url.netloc.endswith(":8599"):
                    seen.append((path, r.request.method))
                    headers = {"Access-Control-Allow-Origin": origin, "Access-Control-Allow-Methods": "GET,POST,OPTIONS", "Access-Control-Allow-Headers": "*"}
                    if r.request.method == "OPTIONS":
                        return r.fulfill(status=204,headers=headers)
                    data = {"success": True,"data":[]}
                    if path.endswith("/buyer-rfqs"):
                        args = parse_qs(url.query)
                        rows = [{"id": 10, "document_number":"RFQ-001","company_id":25,"status":"draft","display_status":"draft","updated_at":"2026-01-01","created_at":"2026-01-01","issued_at":"2026-01-01","due_at":"2027-01-01"}]
                        matched = args.get("status", ["draft"])[0] == "draft" and args.get("search", ["001"])[0] in "RFQ-001"
                        data = {"data":rows if matched else [],"counts":{"draft":21 if matched else 0},"meta":{"total":21 if matched else 0}}
                    elif path.endswith("/vendors"):
                        data["data"] = {"vendors":[{"id":25,"name":"Sample Supplier"}]}
                    elif path.endswith("/categories-lists"):
                        data["data"] = {"categories":[{"id":44,"name":"Packaging","children":[]}]}
                    elif "/auth/profile/" in path:
                        data["data"] = {"item":profile}
                    elif path.endswith("/home-page"):
                        data["data"] = {"categories":[], "products":[], "vendors":[]}
                    elif path.endswith("/nexus/launch"):
                        data["data"] = {"ticket":"a"*43,"form_action":"https://nexus.example.test/session/launch"}
                    return r.fulfill(json=data, headers=headers)
                if url.hostname == "nexus.example.test":
                    assert r.request.method == "POST" and r.request.post_data == "ticket=" + "a"*43
                    seen.append((path, "ticket POST"))
                    return r.fulfill(content_type="text/html",body="<h1>Launch accepted</h1>")
                if url.netloc != urlparse(origin).netloc:
                    return r.abort()
                return r.continue_()
            page.route("**/*", route)
            return ctx,page,seen,errors

        ctx,page,seen,errors = session()
        page.goto(origin)
        expect(page.locator(".ss-welcome h1")).to_have_text("Marketplace")
        expect(page.locator(".header__logo img")).to_have_attribute("alt","Silky Systems")
        page.keyboard.press("Control+k")
        expect(page.locator('[role="search"] input')).to_be_focused()
        page.locator(".ss-rail").get_by_role("link",name="Packaging",exact=True).click()
        expect(page).to_have_url(re.compile(r"category_id=44"))
        page.locator(".ss-menu-toggle").click()
        expect(page.locator(".ss-shell")).to_have_class(re.compile("ss-compact"))
        assert not errors,errors
        completed += ["anonymous storefront and Silky identity", "catalog navigation and keyboard search", "desktop menu collapse"]
        for path in ("/pages/categories", "/pages/vendors", "/pages/shop", "/pages/made-in-saudi", "/pages/added-services", "/pages/raw-materials", "/pages/cart", "/pages/contact"):
            page.goto(origin+path+"/",wait_until="domcontentloaded")
            expect(page.locator(".ss-content")).to_be_visible()
            expect(page.locator(".ss-content").locator("h1,h2,.page__title").first).to_be_visible()
            assert not errors, (path, errors)
            completed.append("public " + path)
        page.goto(origin+"/vendor-hub/products/")
        expect(page).to_have_url(re.compile(r"/pages/login"))
        expect(page.get_by_alt_text("Silky Logo")).to_be_visible()
        completed.append("guest vendor route redirects to branded login")
        ctx.close()

        ctx,page,seen,errors = session("merchant")
        page.goto(origin+"/pages/rfq/")
        expect(page.get_by_text("RFQ-001",exact=True)).to_be_visible()
        expect(page.locator(".ss-kpi strong").first).to_have_text("21")
        expect(page.locator(".ss-kpi")).to_have_count(5)
        screenshot(page,"merchant-rfqs")
        page.locator(".ss-rfq-toolbar select").select_option("expired")
        expect(page.get_by_text("No matching requests")).to_be_visible()
        expect(page.locator(".ss-kpi strong").first).to_have_text("0")
        page.get_by_role("link",name="Source in Nexus").click()
        page.get_by_role("button",name="Open Silky Nexus").click()
        expect(page.get_by_role("heading",name="Launch accepted")).to_be_visible()
        assert ("/session/launch","ticket POST") in seen
        assert not errors,errors
        completed += ["merchant RFQs and five full-result KPIs", "filtered empty state", "one-time SSO form handoff"]
        ctx.close()

        ctx,page,seen,errors = session("vendor")
        page.goto(origin+"/vendor-hub/products/")
        expect(page.locator(".ss-rail")).to_be_visible()
        page.locator(".ss-rail").get_by_role("button",name="Sell").click()
        expect(page.locator(".ss-rail").get_by_role("link",name="Sales orders")).to_be_visible()
        page.locator(".ss-rail").get_by_role("button",name="Govern").click()
        expect(page.locator(".ss-rail").get_by_role("link",name="ZATCA settings")).to_be_visible()
        page.locator(".ss-rail").get_by_role("button",name="Intelligence").click()
        expect(page.locator(".ss-rail").get_by_role("link",name="Silky Nexus")).to_be_visible()
        screenshot(page,"vendor-navigation")
        page.locator(".ss-rail").get_by_role("link",name="Silky Nexus").click()
        expect(page.locator(".ss-launch h1")).to_have_text("Silky Nexus")
        assert not errors,errors
        completed += ["vendor catalog route", "Sell, Govern and Intelligence groups", "vendor Nexus entry"]
        for route in ("warehouses","customers","vendors","quotations","sales-orders","purchase-orders","invoices","bills","credit-notes","debit-notes","fulfillment","ai-suggestions","settings/general","settings/zatca"):
            page.goto(origin+"/vendor-hub/"+route+"/", wait_until="domcontentloaded")
            expect(page.locator(".ss-vendor-content")).to_be_visible()
            assert page.locator(".ss-vendor-content").inner_text().strip(), route
            assert not errors, (route, errors)
            completed.append("vendor " + route)
        ctx.close()

        ctx,page,seen,errors = session("merchant",mobile=True,arabic=True)
        page.goto(origin+"/pages/rfq/")
        expect(page.locator(".ss-shell")).to_have_attribute("dir","rtl")
        expect(page.locator(".ss-kpi")).to_have_count(5)
        screenshot(page,"arabic-mobile-rfqs")
        page.locator(".ss-menu-toggle").click()
        expect(page.locator(".ss-rail")).to_be_visible()
        page.keyboard.press("Escape")
        expect(page.locator(".ss-rail")).not_to_be_visible()
        assert page.evaluate("document.documentElement.scrollWidth <= innerWidth+1")
        assert not errors,errors
        completed += ["mobile Arabic direction","mobile drawer and Escape","390px viewport without horizontal overflow"]
        ctx.close()
        browser.close()
    for check in completed: print("PASS",check)
    print(f"{len(completed)} marketplace browser checks passed")


if __name__=="__main__":
    run()
