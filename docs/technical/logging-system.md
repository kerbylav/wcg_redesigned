# Logging System Documentation

## Overview

Мастерская писателей implements a comprehensive logging system through the `ModuleLogger` class, providing structured logging with multiple severity levels, automatic rotation, and performance profiling capabilities.

## Core Components

### 1. Logger Module (`ModuleLogger`)

**Location**: `src/www/engine/modules/logger/Logger.class.php`

The main logging module provides:

- **Three severity levels**:
  - `DEBUG` - Detailed information for debugging
  - `NOTICE` - General informational messages
  - `ERROR` - Error conditions

- **Key features**:
  - Configurable write threshold
  - Optional stack trace recording
  - Automatic log rotation
  - Process ID and random ID tracking for concurrent request identification

#### Usage Example

```php
// Get logger instance (typically through Engine)
$logger = Engine::GetLogger();

// Log at different levels
$logger->Debug('Processing user request');
$logger->Notice('User registration completed');
$logger->Error('Database connection failed');

// Configure logging
$logger->SetWriteLevel('ERROR'); // Only log ERROR and above
$logger->SetUseTrace(true);      // Include stack traces
$logger->SetUseRotate(true);     // Enable automatic rotation
```

### 2. Configuration

**Location**: `src/www/config/config.php`

#### General Logging Settings

```php
// Main application log
$config['sys']['logs']['file'] = 'log.log';

// SQL logging
$config['sys']['logs']['sql_query'] = false;
$config['sys']['logs']['sql_query_file'] = 'sql_query.log';
$config['sys']['logs']['sql_error'] = true;
$config['sys']['logs']['sql_error_file'] = 'sql_error.log';

// Cron job logging
$config['sys']['logs']['cron'] = true;
$config['sys']['logs']['cron_file'] = 'cron.log';

// Performance profiling
$config['sys']['logs']['profiler'] = false;
$config['sys']['logs']['profiler_file'] = 'profiler.log';
```

### 3. Performance Profiler

**Location**: `src/www/engine/lib/internal/ProfilerSimple/Profiler.class.php`

The `ProfilerSimple` class provides performance measurement capabilities:

```php
$profiler = ProfilerSimple::getInstance();
$profiler->Start('database_query');
// ... code to profile ...
$profiler->Stop('database_query');
```

Profiler output includes:
- Timestamp
- Request ID
- Execution time
- Start/stop times
- Custom labels and comments

## Log Format

### Standard Log Entry

```
[2025-01-24 10:30:45][12345][4567][ERROR][Database connection timeout]
```

Format: `[timestamp][process_id][random_id][level][message]`

### With Stack Trace

```
[2025-01-24 10:30:45][12345][4567][ERROR][Database error][/path/to/file.php(line:123){function()} => /path/to/caller.php(line:456){caller()}]
```

### Profiler Log Entry

```
2025-01-24 10:30:45	req_123	0.045	1611234645.123	1611234645.168	db_query	0	SELECT * FROM users	Found 150 records
```

Tab-delimited format with: date, request_id, duration, start_time, stop_time, timer_id, parent_id, label, comment

## Log Storage

- **Location**: `/logs/` directory (outside the web root)
- **Permissions**: Must be writable by the web server
- **Rotation**: Automatic when file size exceeds threshold (default: 1MB)

### Log Rotation

When a log file reaches the size limit:
1. Current file is renamed with numeric suffix (e.g., `log.1.log`)
2. Existing numbered files are incremented (e.g., `log.1.log` → `log.2.log`)
3. New empty log file is created

## Special Log Types

### SQL Query Logging

When enabled, logs all database queries:
- Query text
- Execution time
- Affected rows
- Error messages (if any)

### Cron Job Logging

Tracks scheduled task execution:
- Task name
- Start/end times
- Success/failure status
- Output/errors

### Error Logging

Captures PHP errors and exceptions:
- Error level
- Message
- File and line number
- Stack trace

## Best Practices

1. **Use appropriate log levels**:
   - `DEBUG` for development and troubleshooting
   - `NOTICE` for significant events
   - `ERROR` for error conditions requiring attention

2. **Configure production logging**:
   ```php
   $logger->SetWriteLevel('ERROR'); // Only log errors in production
   $logger->SetUseTrace(false);     // Disable stack traces for performance
   ```

3. **Implement log monitoring**:
   - Monitor log file sizes
   - Set up alerts for ERROR entries
   - Regularly archive old log files

4. **Security considerations**:
   - Never log sensitive data (passwords, credit cards)
   - Ensure log directory is not web-accessible
   - Implement proper file permissions

## Integration Points

The logging system integrates with:

- **Database layer**: SQL query and error logging
- **Cron system**: Task execution logging
- **Error handling**: PHP error capture
- **Performance monitoring**: Profiler integration

## Troubleshooting

### Common Issues

1. **Logs not writing**:
   - Check directory permissions
   - Verify configuration settings
   - Ensure logger is initialized

2. **Performance impact**:
   - Disable DEBUG level in production
   - Turn off stack traces
   - Use log rotation to manage file sizes

3. **Missing logs**:
   - Check write level configuration
   - Verify logger initialization
   - Look for PHP errors preventing execution