<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Monitoring Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration for application monitoring,
    | alerting, and performance tracking.
    |
    */

    'enabled' => env('MONITORING_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Health Check Settings
    |--------------------------------------------------------------------------
    */
    'health_check' => [
        'enabled' => env('HEALTH_CHECK_ENABLED', true),
        'interval' => env('HEALTH_CHECK_INTERVAL', 300), // 5 minutes
        'timeout' => env('HEALTH_CHECK_TIMEOUT', 30), // 30 seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Monitoring
    |--------------------------------------------------------------------------
    */
    'performance' => [
        'enabled' => env('PERFORMANCE_MONITORING_ENABLED', true),
        'slow_query_threshold' => env('SLOW_QUERY_THRESHOLD', 100), // milliseconds
        'memory_threshold' => env('MEMORY_THRESHOLD', 80), // percentage
        'response_time_threshold' => env('RESPONSE_TIME_THRESHOLD', 2000), // milliseconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Monitoring
    |--------------------------------------------------------------------------
    */
    'security' => [
        'enabled' => env('SECURITY_MONITORING_ENABLED', true),
        'failed_login_threshold' => env('FAILED_LOGIN_THRESHOLD', 5),
        'suspicious_activity_threshold' => env('SUSPICIOUS_ACTIVITY_THRESHOLD', 10),
        'rate_limit_violation_threshold' => env('RATE_LIMIT_VIOLATION_THRESHOLD', 20),
    ],

    /*
    |--------------------------------------------------------------------------
    | Alerting Configuration
    |--------------------------------------------------------------------------
    */
    'alerts' => [
        'enabled' => env('ALERTS_ENABLED', true),
        
        // Email alerts
        'email' => [
            'enabled' => env('EMAIL_ALERTS_ENABLED', false),
            'recipients' => explode(',', env('ALERT_EMAIL_RECIPIENTS', '')),
            'from_address' => env('ALERT_FROM_ADDRESS', 'alerts@your-domain.com'),
            'from_name' => env('ALERT_FROM_NAME', 'Uni2Work Alerts'),
        ],

        // Slack alerts
        'slack' => [
            'enabled' => env('SLACK_ALERTS_ENABLED', false),
            'webhook_url' => env('SLACK_WEBHOOK_URL'),
            'channel' => env('SLACK_CHANNEL', '#alerts'),
            'username' => env('SLACK_USERNAME', 'Uni2Work Monitor'),
        ],

        // SMS alerts (if using Twilio or similar)
        'sms' => [
            'enabled' => env('SMS_ALERTS_ENABLED', false),
            'recipients' => explode(',', env('SMS_RECIPIENTS', '')),
            'provider' => env('SMS_PROVIDER', 'twilio'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Metrics Collection
    |--------------------------------------------------------------------------
    */
    'metrics' => [
        'enabled' => env('METRICS_ENABLED', true),
        'collection_interval' => env('METRICS_COLLECTION_INTERVAL', 60), // seconds
        
        // Database metrics
        'database' => [
            'enabled' => true,
            'slow_queries' => true,
            'connection_pool' => true,
            'query_count' => true,
        ],

        // Cache metrics
        'cache' => [
            'enabled' => true,
            'hit_rate' => true,
            'miss_rate' => true,
            'memory_usage' => true,
        ],

        // Application metrics
        'application' => [
            'enabled' => true,
            'response_times' => true,
            'error_rates' => true,
            'throughput' => true,
            'memory_usage' => true,
        ],

        // Business metrics
        'business' => [
            'enabled' => true,
            'active_users' => true,
            'new_registrations' => true,
            'job_applications' => true,
            'successful_matches' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'enabled' => env('MONITORING_LOGGING_ENABLED', true),
        'level' => env('MONITORING_LOG_LEVEL', 'info'),
        'retention_days' => env('MONITORING_LOG_RETENTION', 30),
        
        // Audit logging
        'audit' => [
            'enabled' => env('AUDIT_LOGGING_ENABLED', true),
            'events' => [
                'user_login',
                'user_logout',
                'user_registration',
                'profile_update',
                'job_application',
                'admin_action',
                'security_event',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dashboard Configuration
    |--------------------------------------------------------------------------
    */
    'dashboard' => [
        'enabled' => env('MONITORING_DASHBOARD_ENABLED', true),
        'refresh_interval' => env('DASHBOARD_REFRESH_INTERVAL', 30), // seconds
        'max_data_points' => env('DASHBOARD_MAX_DATA_POINTS', 1000),
        
        // Widgets
        'widgets' => [
            'system_health' => true,
            'performance_metrics' => true,
            'security_alerts' => true,
            'business_metrics' => true,
            'recent_activity' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | External Monitoring Services
    |--------------------------------------------------------------------------
    */
    'external' => [
        // Uptime monitoring (e.g., Pingdom, UptimeRobot)
        'uptime' => [
            'enabled' => env('UPTIME_MONITORING_ENABLED', false),
            'urls' => explode(',', env('UPTIME_MONITOR_URLS', '')),
        ],

        // Error tracking (e.g., Sentry, Bugsnag)
        'error_tracking' => [
            'enabled' => env('ERROR_TRACKING_ENABLED', false),
            'provider' => env('ERROR_TRACKING_PROVIDER', 'sentry'),
            'dsn' => env('ERROR_TRACKING_DSN'),
        ],

        // Application Performance Monitoring (e.g., New Relic, DataDog)
        'apm' => [
            'enabled' => env('APM_ENABLED', false),
            'provider' => env('APM_PROVIDER', 'newrelic'),
            'license_key' => env('APM_LICENSE_KEY'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode
    |--------------------------------------------------------------------------
    */
    'maintenance' => [
        'enabled' => env('MAINTENANCE_MODE_ENABLED', false),
        'allowed_ips' => explode(',', env('MAINTENANCE_ALLOWED_IPS', '')),
        'notification_recipients' => explode(',', env('MAINTENANCE_NOTIFICATION_RECIPIENTS', '')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Monitoring
    |--------------------------------------------------------------------------
    */
    'backup' => [
        'enabled' => env('BACKUP_MONITORING_ENABLED', true),
        'check_interval' => env('BACKUP_CHECK_INTERVAL', 86400), // 24 hours
        'retention_days' => env('BACKUP_RETENTION_DAYS', 30),
        'notification_on_failure' => env('BACKUP_NOTIFICATION_ON_FAILURE', true),
    ],
];
