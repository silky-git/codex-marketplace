FROM node:24-bookworm-slim AS build
WORKDIR /build
COPY . .
RUN npm run build && npm test

FROM node:24-bookworm-slim
ENV NODE_ENV=production NEXUS_HOST=0.0.0.0 PORT=8080 NEXUS_DB=/data/nexus.sqlite
WORKDIR /app
RUN mkdir -p /data && chown node:node /data
COPY --from=build --chown=node:node /build/package*.json ./
COPY --from=build --chown=node:node /build/bin ./bin
COPY --from=build --chown=node:node /build/src ./src
COPY --from=build --chown=node:node /build/integrations ./integrations
COPY --from=build --chown=node:node /build/public ./public
USER node
EXPOSE 8080
HEALTHCHECK --interval=20s --timeout=3s --start-period=10s CMD node -e "fetch('http://127.0.0.1:8080/health/ready').then(r=>process.exit(r.ok?0:1)).catch(()=>process.exit(1))"
CMD ["node","bin/start.mjs"]

