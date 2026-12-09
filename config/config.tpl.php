; <?php exit; ?> DO NOT REMOVE THIS LINE
; file automatically generated or modified by Matomo; you can manually override the default values in global.ini.php by redefining them in this file.
[database]
host = "${MATOMO_DATABASE_HOST}"
username = "${MATOMO_DATABASE_USER}"
password = "${MATOMO_DATABASE_PASSWORD}"
dbname = "${MATOMO_DATABASE_NAME}"
enable_ssl = ${MATOMO_ENABLE_DATABASE_SSL}
ssl_ca = "${MATOMO_DATABASE_SSL_CA_FILE}"
ssl_cert = "${MATOMO_DATABASE_SSL_CERT_FILE}"
ssl_key = "${MATOMO_DATABASE_SSL_KEY_FILE}"
ssl_no_verify = ${MATOMO_NO_VERIFY_DATABASE_SSL}
charset = "utf8mb4"
collation = "utf8mb4_0900_ai_ci"

[database_reader]
host = "${MATOMO_DATABASE_READER_HOST}"
username = "${MATOMO_DATABASE_USER}"
password = "${MATOMO_DATABASE_PASSWORD}"
dbname = "${MATOMO_DATABASE_NAME}"
enable_ssl = ${MATOMO_ENABLE_DATABASE_SSL}
ssl_ca = "${MATOMO_DATABASE_SSL_CA_FILE}"
ssl_cert = "${MATOMO_DATABASE_SSL_CERT_FILE}"
ssl_key = "${MATOMO_DATABASE_SSL_KEY_FILE}"
ssl_no_verify = ${MATOMO_NO_VERIFY_DATABASE_SSL}
charset = "utf8mb4"
collation = "utf8mb4_0900_ai_ci"

[General]
force_ssl = ${MATOMO_ENABLE_FORCE_SSL}
assume_secure_protocol = ${MATOMO_ENABLE_ASSUME_SECURE_PROTOCOL}
multi_server_environment = ${MATOMO_MULTI_SERVER_ENVIRONMENT}
enable_trusted_host_check = ${MATOMO_ENABLE_TRUSTED_HOST_CHECK}
trusted_hosts[] = "${MATOMO_TRUSTED_HOST_0}"
trusted_hosts[] = "${MATOMO_TRUSTED_HOST_1}"
trusted_hosts[] = "${MATOMO_TRUSTED_HOST_2}"
trusted_hosts[] = "${MATOMO_TRUSTED_HOST_3}"
salt = "${MATOMO_GENERAL_SALT}"
proxy_client_headers[] = "${MATOMO_PROXY_CLIENT_HEADER_0}"
proxy_client_headers[] = "${MATOMO_PROXY_CLIENT_HEADER_1}"
proxy_client_headers[] = "${MATOMO_PROXY_CLIENT_HEADER_2}"
proxy_client_headers[] = "${MATOMO_PROXY_CLIENT_HEADER_3}"
proxy_ip_read_last_in_list = ${MATOMO_PROXY_IP_READ_LAST_IN_LIST:-1}
proxy_host_headers[] = "${MATOMO_PROXY_HOST_HEADER}"
proxy_scheme_headers[] = "HTTP_X_FORWARDED_PROTO"
proxy_scheme_headers[] = "HTTP_X_FORWARDED_SCHEME"
proxy_scheme_headers[] = "HTTP_X_URL_SCHEME"

; do not show update notification in web frontend to normal users
show_update_notification_to_superusers_only = 1
; do not send email when updates are available
enable_update_communication = 0

minimum_memory_limit_when_archiving = ${MATOMO_MEMORY_LIMIT_WHEN_ARCHIVING}

# tune down daily archiving frequency like in Matomo Cloud
#   https://matomo.org/faq/on-premise/what-is-the-optimal-setting-for-time_before_today_archive_considered_outdated/
enable_general_settings_admin = 0
time_before_today_archive_considered_outdated = 10800

enable_browser_archiving_triggering = 0
browser_archiving_disabled_enforce = 1
enable_sql_optimize_queries = 0

action_title_category_delimiter = /

; maximum number of rows for any of the Referers tables (keywords, search engines, campaigns, etc.), and Custom variables names
datatable_archiving_maximum_rows_referrers = 500000
; maximum number of rows for any of the Referers subtable (search engines by keyword, keyword by campaign, etc.), and Custom variables values
datatable_archiving_maximum_rows_subtable_referrers = 500000

; maximum number of rows for any of the Actions tables (pages, downloads, outlinks)
datatable_archiving_maximum_rows_actions = 500000
; maximum number of rows for pages in categories (sub pages, when clicking on the + for a page category)
datatable_archiving_maximum_rows_subtable_actions = 50001

; maximum number of rows for any of the Events tables (Categories, Actions, Names)
datatable_archiving_maximum_rows_events = 500000
; maximum number of rows for sub-tables of the Events tables (eg. for the subtables Categories>Actions or Categories>Names).
datatable_archiving_maximum_rows_subtable_events = 100


; maximum number of rows for the Site Search table
 datatable_archiving_maximum_rows_site_search = 500000

; maximum number of rows for the User ID report
datatable_archiving_maximum_rows_userid_users = 500000

[log]
log_writers[] = "file"
log_writers[] = "screen"
; log_level = INFO
logger_file_path = tmp/logs/matomo.log

[CustomReports]
custom_reports_max_execution_time = 2700
custom_reports_disabled_dimensions = "CoreHome.VisitLastActionDate"
datatable_archiving_maximum_rows_custom_reports = 1000
datatable_archiving_maximum_rows_subtable_custom_reports = 500

datatable_archiving_maximum_rows_custom_reports_dimensions_default = 500
datatable_archiving_maximum_rows_subtable_custom_reports_dimensions_default = 100
datatable_archiving_maximum_rows_custom_reports_dimensions_1 = 500
datatable_archiving_maximum_rows_subtable_custom_reports_dimensions_1 = 100
datatable_archiving_maximum_rows_custom_reports_dimensions_2 = 500
datatable_archiving_maximum_rows_subtable_custom_reports_dimensions_2 = 100
datatable_archiving_maximum_rows_custom_reports_dimensions_3 = 500
datatable_archiving_maximum_rows_subtable_custom_reports_dimensions_3 = 100

[AdvertisingConversionExport]
salt = "${MATOMO_ADVERTISINGCONVERSIONEXPORT_SALT}"

[FormAnalytics]
max_no_of_form_requests_allowed = 500
max_no_of_form_submission_requests_allowed = 500
max_no_of_form_fields_allowed = 2000

[HeatmapSessionRecording]
add_tracking_code_only_when_needed = 1
session_recording_sample_limits = "50,100,250,500,1000,2000,5000"
load_css_from_db = 1
max_time_allowed_on_page_column_limit = "9.2233720368548E+18"
default_heatmap_width = 1920

[SearchEngineKeywordsPerformance]
encryption_key = "${MATOMO_SEARCHENGINEKEYWORDSPERFORMANCE_KEY}"

[TrackingSpamPrevention]
block_cloud_sync_throw_exception_on_error = 0

[mail]
transport = "smtp"
port = "25"
host = "127.0.0.1"
encryption = "none"
defaultHostnameIfEmpty = matomo.ramsalt.com

[PluginsInstalled]
PluginsInstalled[] = "CustomDimensions"
PluginsInstalled[] = "CoreVue"
PluginsInstalled[] = "CorePluginsAdmin"
PluginsInstalled[] = "CoreAdminHome"
PluginsInstalled[] = "CoreHome"
PluginsInstalled[] = "WebsiteMeasurable"
PluginsInstalled[] = "IntranetMeasurable"
PluginsInstalled[] = "Diagnostics"
PluginsInstalled[] = "CoreVisualizations"
PluginsInstalled[] = "Proxy"
PluginsInstalled[] = "API"
PluginsInstalled[] = "Widgetize"
PluginsInstalled[] = "Transitions"
PluginsInstalled[] = "LanguagesManager"
PluginsInstalled[] = "Actions"
PluginsInstalled[] = "Dashboard"
PluginsInstalled[] = "MultiSites"
PluginsInstalled[] = "Referrers"
PluginsInstalled[] = "UserLanguage"
PluginsInstalled[] = "DevicesDetection"
PluginsInstalled[] = "Goals"
PluginsInstalled[] = "Ecommerce"
PluginsInstalled[] = "SEO"
PluginsInstalled[] = "Events"
PluginsInstalled[] = "UserCountry"
PluginsInstalled[] = "GeoIp2"
PluginsInstalled[] = "VisitsSummary"
PluginsInstalled[] = "VisitFrequency"
PluginsInstalled[] = "VisitTime"
PluginsInstalled[] = "VisitorInterest"
PluginsInstalled[] = "RssWidget"
PluginsInstalled[] = "Feedback"
PluginsInstalled[] = "Monolog"
PluginsInstalled[] = "Login"
PluginsInstalled[] = "TwoFactorAuth"
PluginsInstalled[] = "UsersManager"
PluginsInstalled[] = "SitesManager"
PluginsInstalled[] = "Installation"
PluginsInstalled[] = "CoreUpdater"
PluginsInstalled[] = "CoreConsole"
PluginsInstalled[] = "ScheduledReports"
PluginsInstalled[] = "UserCountryMap"
PluginsInstalled[] = "Live"
PluginsInstalled[] = "PrivacyManager"
PluginsInstalled[] = "ImageGraph"
PluginsInstalled[] = "Annotations"
PluginsInstalled[] = "MobileMessaging"
PluginsInstalled[] = "Overlay"
PluginsInstalled[] = "SegmentEditor"
PluginsInstalled[] = "Insights"
PluginsInstalled[] = "Morpheus"
PluginsInstalled[] = "Contents"
PluginsInstalled[] = "BulkTracking"
PluginsInstalled[] = "Resolution"
PluginsInstalled[] = "DevicePlugins"
PluginsInstalled[] = "Heartbeat"
PluginsInstalled[] = "Intl"
PluginsInstalled[] = "Marketplace"
PluginsInstalled[] = "ProfessionalServices"
PluginsInstalled[] = "UserId"
PluginsInstalled[] = "CustomJsTracker"
PluginsInstalled[] = "Tour"
PluginsInstalled[] = "PagePerformance"
PluginsInstalled[] = "MarketingCampaignsReporting"
