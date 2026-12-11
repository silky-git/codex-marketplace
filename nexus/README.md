# Silky Nexus

Silky Nexus is a bilingual sourcing and fulfillment workspace for the Silky Marketplace. Merchants publish RFQs, compare feasible split awards, negotiate privately and release orders. Vendors publish stock, production or service capacity, negotiate and record dispatch. Buyers verify receipts. The decision trace records the terms and outcome available to each organization.

## Run locally

Use Node 24.13 or later within the Node 24 series. All runtime dependencies are included.

```sh
npm run build
npm test
npm run demo
```

Open the loopback URL printed by the service. Demo mode creates synthetic organizations in a temporary database. Its workspace selector lets you exercise both roles. For Chromium coverage, install Python Playwright and Chromium, then run `python tests/browser_flow.py`.

## Deploy and connect the marketplace

1. Set `NEXUS_DOMAIN` and `NEXUS_LAUNCH_ORIGINS` in the Compose environment. Use the exact HTTPS origin of the merchant and vendor web app. Point the Nexus domain at the host and run `docker compose up -d --build`. The service uses a persistent SQLite volume on one host. Caddy terminates HTTPS. The production startup uses an empty database.
2. Register each buyer or vendor with `docker compose exec nexus node bin/manage.mjs init-org merchant "Merchant name" owner@example.test "Riyadh"`. Substitute the actual role, organization and verified email privately. Add additional members with `invite ORG_ID EMAIL NAME`. The signed-in marketplace email must exist within that Nexus organization.
3. Issue a distinct service key for each participating company with `docker compose exec nexus node bin/manage.mjs key ORG_ID marketplace sso`. Set Laravel's `NEXUS_ORIGIN` to the Nexus HTTPS origin and `NEXUS_COMPANY_KEYS` to a secret JSON object mapping marketplace company IDs to the corresponding keys. Refresh Laravel's cached configuration after setting them.
4. Open **Intelligence → Silky Nexus** from the marketplace, then **Open Silky Nexus**. Laravel checks the authenticated user's company membership. The successful handoff uses a one-time, 60-second token submitted by POST. The service key stays in Laravel.
5. Publish capacity and invite eligible suppliers to an RFQ. A standalone session also supports invitation activation and email sign-in. Deploy the updated Nuxt frontend and Laravel module together.

## ERP and fulfillment events

`/openapi.json` lists the authenticated API, accepted fields and scopes. Use a separate integration key with the minimum scopes. `integrations/client.mjs` ingests stock, production or service records and RFQs with stable external references. Run `node integrations/bridge.mjs import` with JSON Lines on stdin and configure `NEXUS_URL` and `NEXUS_KEY`.

For order delivery, point `NEXUS_EVENT_SINK` at the receiving OMS, set `NEXUS_SINK_SECRET` on both sides and configure a persistent `NEXUS_BRIDGE_DB` per adapter. Run `node integrations/bridge.mjs watch` with an organization key scoped to `read,events`. The receiver acknowledges after committing the event digest. For the built-in marketplace receiver, run the Laravel migration and set the sink to `https://<marketplace-api>/api/marketplace/nexus/events/<company-id>`. Configure Laravel `NEXUS_EVENT_COMPANIES` privately as a JSON map of company ID to `{"org_id":"…","secret":"…"}`. Every party gets its own signing secret. Both merchant and vendor can view accepted orders under **Intelligence → Network orders**. Signed deliveries update dispatched, received and short-closed quantities within one database transaction.

The standalone reference receiver in `integrations/receiver.mjs` maintains an idempotent SQLite order and movement inbox. Adapt that transaction to the destination OMS when connecting a live installation. Import and delivery are explicitly configured, and the deployment does not infer commercial terms from historical orders.

## Operations

- Liveness is available at `/health/live` and readiness at `/health/ready`. Use one writable service replica per SQLite volume.
- Back up a running node with `node bin/manage.mjs backup /data/backup.sqlite` using a new filename. Restore an offline copy to the configured `NEXUS_DB` path before restarting.
- Use `revoke-key KEY_ID` to rotate an integration credential. Give activation codes directly to the named user.
- Configure `VLLM_BASE_URL`, `VLLM_MODEL` and optionally `VLLM_API_KEY` for private model-assisted demand entry. Without a model, the local bilingual parser remains available. Allocation and award validation run deterministically.
- Export the decision proof from the RFQ and run `node bin/verify-proof.mjs FILE`. Amounts in the API use integer halalas. Savings apply only to accepted units with a recorded baseline.

