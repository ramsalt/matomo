ARG MATOMO_VERSION="6.0"
ARG WODBY_TAG="r33"

FROM wodby/matomo:${MATOMO_VERSION}-${WODBY_TAG}

# Change user for privileged actions
USER 0

RUN apk add --no-cache gettext

ARG LICENSE_KEY
ARG PLUGIN_LIST=" \
AdvertisingConversionExport:6.0.9 \
BotTracker:6.0.0 \
CustomAlerts:6.0.7 \
CustomReports:6.2.4 \
CustomVariables:6.0.5 \
FormAnalytics:6.0.12 \
HeatmapSessionRecording:6.0.13 \
InvalidateReports:6.0.0 \
JsTrackerCustom:6.0.7 \
LogViewer:6.0.7 \
MarketingCampaignsReporting:6.1.4 \
McpServer:6.1.0 \
OAuth2:6.1.4 \
SearchEngineKeywordsPerformance:6.0.14 \
Slack:6.0.7 \
TasksTimetable:6.0.4 \
"

WORKDIR /usr/src/matomo-plugins
RUN set -e && \
    for PLUGIN in $PLUGIN_LIST; do \
        IFS=':' read PLUGIN_NAME PLUGIN_VERSION < <(echo $PLUGIN) && \
        curl -f -sS --output $PLUGIN_NAME.zip --data "access_token=$LICENSE_KEY" "https://plugins.matomo.org/api/2.0/plugins/$PLUGIN_NAME/download/${PLUGIN_VERSION:-latest}?matomo=$MATOMO_VERSION" && \
        unzip $PLUGIN_NAME.zip && \
        rm $PLUGIN_NAME.zip || exit 1; \
    done && \
    chmod -R a+r /usr/src/matomo-plugins

WORKDIR /var/www/html
COPY --chown=wodby:wodby config /usr/src/matomo-config

# Revert to non-privileged user
USER 1000

COPY bin /usr/local/bin/
COPY init /docker-entrypoint-init.d/
