# Vayupak Backend — Node.js 24 API container
FROM node:24-alpine

WORKDIR /app

# Install production dependencies only
COPY backend/package.json backend/package-lock.json ./
RUN npm ci --omit=dev && npm cache clean --force

# Copy application source (excludes .env, reports, storage, credentials via .dockerignore)
COPY backend/ .

# Create non-root runtime user
RUN addgroup -S appgroup && adduser -S appuser -G appgroup
RUN chown -R appuser:appgroup /app
USER appuser

# Container interface binding (overridden by Compose: HOST=0.0.0.0)
ENV HOST=0.0.0.0
ENV PORT=3000
ENV NODE_ENV=production
ENV DB_TARGET_MODE=docker

EXPOSE 3000

CMD ["npm", "start"]
