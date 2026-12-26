# Tahap 1: build aplikasi, juga sebagai non-root
FROM node:22-alpine AS build
WORKDIR /app
RUN chown node:node /app
COPY --chown=node:node package.json package-lock.json ./
USER node
RUN npm ci
COPY --chown=node:node . .
RUN npm run build

# Tahap 2: sajikan hasil build, tanpa node_modules dan tanpa root
FROM nginxinc/nginx-unprivileged:1.30.6-alpine
COPY --chown=nginx:nginx nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=build --chown=nginx:nginx /app/dist /usr/share/nginx/html
USER nginx
EXPOSE 8080