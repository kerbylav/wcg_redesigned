# Task System Implementation Guide

This guide provides information about implementing background task systems in Мастерская писателей and choosing appropriate approaches for different use cases.

## Table of Contents

1. [Quick Overview](#quick-overview)
2. [Implementation Approaches](#implementation-approaches)
3. [When to Use Each Approach](#when-to-use-each-approach)
4. [Implementation Strategies](#implementation-strategies)
5. [Performance Considerations](#performance-considerations)
6. [Best Practices](#best-practices)

## Quick Overview

| Feature | PHP Cron | Custom Plugin System | External Queue |
|---------|----------|---------------------|----------------|
| **Architecture** | Built-in cron | Plugin-based | External service |
| **Setup Complexity** | Simple | Medium | Complex |
| **Concurrency** | Sequential | Configurable | High |
| **Progress Tracking** | Basic logging | Advanced with DB | Depends on implementation |
| **Resource Usage** | Low | Medium | Varies |
| **Suitable For** | System tasks | App-specific tasks | High-volume processing |

## Implementation Approaches

### PHP Cron Approach

The traditional approach using cron daemon in Docker containers:

```php
// Simple task execution
function processEmailQueue() {
    $emails = getQueuedEmails();
    foreach ($emails as $email) {
        sendEmail($email);
        markEmailSent($email['id']);
    }
}
```

**Characteristics:**
- Built into Мастерская писателей core
- Scheduled execution via cron daemon
- Simple queue mechanism
- Lock file protection
- Direct PHP script execution

### Custom Plugin System

A more advanced approach using extensible executors:

```php
// Executor pattern
function customTaskExecutor($task, $progress) {
    $progress->setStage('Processing');
    
    // Task implementation
    $data = $task->getData();
    processData($data);
    
    $progress->setStage('Completed');
    return true;
}
```

**Characteristics:**
- Plugin architecture
- Extensible executor pattern
- Progress tracking capabilities
- Error handling with notifications
- Concurrent execution support

### External Queue System

Integration with external queue services:

```php
// Queue integration
class QueueManager {
    public function addTask($type, $data) {
        $this->queueService->push($type, $data);
    }
    
    public function processTask($job) {
        return $this->executeTask($job->type, $job->data);
    }
}
```

## When to Use Each Approach

### Use PHP Cron For:

1. **Simple System Tasks**
   - Email queue processing
   - Log cleanup operations
   - Database maintenance
   - File system operations

2. **Scheduled Operations**
   - Daily/weekly reports
   - Backup operations
   - System health checks
   - Data synchronization

3. **Low-Volume Processing**
   - Small task queues
   - Infrequent operations
   - System maintenance

### Use Custom Plugin System For:

1. **Application-Specific Tasks**
   - User-initiated operations
   - Complex business logic
   - Multi-stage processes
   - Progress tracking needs

2. **Plugin Development**
   - Third-party integrations
   - Extensible functionality
   - Custom workflows
   - Advanced error handling

3. **Interactive Operations**
   - Real-time progress updates
   - User feedback requirements
   - Cancellable operations
   - Status monitoring

### Use External Queue System For:

1. **High-Volume Processing**
   - Thousands of tasks per minute
   - Distributed processing
   - Scalability requirements
   - Load balancing needs

2. **Microservices Architecture**
   - Service decoupling
   - Independent scaling
   - Language agnostic processing
   - Fault tolerance

## Implementation Strategies

### Strategy 1: Simple Cron Implementation

```php
// cron.php - Basic cron setup
class CronManager {
    public function runScheduledTasks() {
        $this->processEmails();
        $this->cleanupLogs();
        $this->updateCaches();
    }
    
    private function processEmails() {
        $lockFile = '/tmp/email-processor.lock';
        if (file_exists($lockFile)) return;
        
        file_put_contents($lockFile, getmypid());
        
        try {
            // Process email queue
            $this->processEmailQueue();
        } finally {
            unlink($lockFile);
        }
    }
}
```

### Strategy 2: Plugin-Based System

```php
// Plugin task system
class TaskPlugin {
    private $executors = [];
    
    public function registerExecutor($type, $callable) {
        $this->executors[$type] = $callable;
    }
    
    public function executeTask($type, $data) {
        if (!isset($this->executors[$type])) {
            throw new Exception("Unknown task type: $type");
        }
        
        $executor = $this->executors[$type];
        return call_user_func($executor, $data);
    }
}
```

### Strategy 3: Database Queue

```php
// Database-backed task queue
class DatabaseQueue {
    public function addTask($type, $data, $priority = 0) {
        $sql = "INSERT INTO task_queue 
                SET type = ?, data = ?, priority = ?, 
                    created_at = NOW(), status = 'pending'";
        $this->db->query($sql, [$type, json_encode($data), $priority]);
    }
    
    public function processNext() {
        $sql = "SELECT * FROM task_queue 
                WHERE status = 'pending' 
                ORDER BY priority DESC, created_at ASC 
                LIMIT 1 FOR UPDATE";
        
        $task = $this->db->queryRow($sql);
        if ($task) {
            $this->executeTask($task);
        }
    }
}
```

## Performance Considerations

### Resource Usage

**Simple Cron:**
- Memory: 64-256MB
- CPU: Low (sequential processing)
- I/O: Minimal
- Suitable for: Basic tasks

**Plugin System:**
- Memory: 256-512MB
- CPU: Medium (parallel possible)
- I/O: Database intensive
- Suitable for: Complex operations

**External Queue:**
- Memory: Varies by implementation
- CPU: Can be high
- Network: Queue service communication
- Suitable for: High-volume processing

### Throughput Examples

```
Simple Email Processing (1000 emails):

PHP Cron:
- Sequential: 20 emails/minute
- Memory: 128MB stable
- Total time: 50 minutes

Plugin System (with concurrency):
- Concurrent: 83 emails/minute
- Memory: 256MB x workers
- Total time: 12 minutes

External Queue (Redis):
- High concurrent: 500+ emails/minute
- Memory: Distributed
- Total time: 2 minutes
```

## Best Practices

### 1. Lock File Management

Always use lock files to prevent concurrent execution:

```php
class TaskLockManager {
    public function acquireLock($taskName) {
        $lockFile = "/tmp/{$taskName}.lock";
        
        if (file_exists($lockFile)) {
            $pid = file_get_contents($lockFile);
            if ($this->isProcessRunning($pid)) {
                return false; // Already running
            }
            unlink($lockFile); // Stale lock
        }
        
        file_put_contents($lockFile, getmypid());
        return true;
    }
}
```

### 2. Error Handling

Implement comprehensive error handling:

```php
class TaskExecutor {
    public function executeWithErrorHandling($task) {
        try {
            $result = $this->execute($task);
            $this->logSuccess($task, $result);
            return $result;
        } catch (Exception $e) {
            $this->logError($task, $e);
            $this->notifyAdministrators($task, $e);
            throw $e;
        }
    }
}
```

### 3. Progress Tracking

For long-running tasks, implement progress tracking:

```php
class ProgressTracker {
    public function updateProgress($taskId, $stage, $percent) {
        $sql = "UPDATE task_progress 
                SET stage = ?, progress = ?, updated_at = NOW() 
                WHERE task_id = ?";
        $this->db->query($sql, [$stage, $percent, $taskId]);
    }
}
```

### 4. Resource Management

Monitor and limit resource usage:

```php
class ResourceManager {
    public function checkMemoryLimit() {
        $usage = memory_get_usage(true);
        $limit = ini_get('memory_limit');
        
        if ($usage > $this->parseBytes($limit) * 0.9) {
            throw new Exception('Memory limit approaching');
        }
    }
}
```

## Migration Strategies

### From Simple to Advanced

1. **Start Simple**: Begin with basic cron tasks
2. **Add Complexity**: Introduce progress tracking
3. **Implement Concurrency**: Add parallel processing
4. **Scale Out**: Move to external queues if needed

### Gradual Enhancement

```php
// Phase 1: Basic cron
function processTasks() {
    // Simple processing
}

// Phase 2: Add progress tracking
function processTasksWithProgress() {
    $total = getTaskCount();
    $processed = 0;
    
    while ($task = getNextTask()) {
        processTask($task);
        updateProgress(++$processed, $total);
    }
}

// Phase 3: Add concurrency
function processTasksConcurrent() {
    $workers = [];
    for ($i = 0; $i < 5; $i++) {
        $workers[] = new TaskWorker();
    }
    
    foreach ($workers as $worker) {
        $worker->start();
    }
}
```

## Decision Matrix

Use this matrix to choose the right approach:

| Criteria | Simple Cron | Plugin System | External Queue |
|----------|-------------|---------------|----------------|
| Task volume < 100/hour | ✓ | | |
| Progress tracking needed | | ✓ | ✓ |
| Plugin extensibility | | ✓ | |
| High concurrency (>5) | | | ✓ |
| Simple maintenance | ✓ | | |
| Scalability requirements | | | ✓ |
| Existing infrastructure | ✓ | ✓ | |
| Complex error handling | | ✓ | ✓ |

## Summary

Choose your task processing approach based on:

- **Volume**: How many tasks per hour/minute
- **Complexity**: Simple vs. multi-stage operations
- **Monitoring**: Progress tracking requirements
- **Resources**: Available memory and CPU
- **Maintenance**: Team expertise and time

Start simple and evolve as needs grow. Most applications can be well-served by PHP cron for basic tasks and plugin systems for complex operations.

## See Also

- [Background Tasks Overview](overview.md)
- [Health Monitoring](../HEALTH_MONITORING.md)