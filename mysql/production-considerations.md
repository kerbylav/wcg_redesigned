# MySQL 8GB Configuration - Production Considerations

## Changes Made for Production Safety

### 1. **innodb_monitor_enable='all'** → DISABLED
- **Reason**: Enabling all InnoDB monitors adds overhead to every operation
- **Impact**: Can degrade performance by 5-15% depending on workload
- **Recommendation**: Enable only specific monitors when debugging issues
- **How to enable temporarily**: 
  ```sql
  SET GLOBAL innodb_monitor_enable = 'module_adaptive_hash';
  SET GLOBAL innodb_monitor_enable = 'module_buffer';
  -- Or for all monitors during troubleshooting:
  SET GLOBAL innodb_monitor_enable = 'all';
  -- Disable after troubleshooting:
  SET GLOBAL innodb_monitor_disable = 'all';
  ```

### 2. **innodb_flush_log_at_trx_commit** → 1 (Production Safe)
- **Changed from**: 2 (performance mode)
- **Changed to**: 1 (full ACID compliance)
- **Impact**: 
  - Value 1: Safest, writes and flushes on every commit
  - Value 2: Writes on commit, flushes once per second (can lose 1 second of transactions)
  - Value 0: Fastest but can lose up to 1 second of transactions
- **Performance trade-off**: ~20-30% write performance reduction
- **Recommendation**: Keep at 1 for production unless you can tolerate potential data loss

## Other Production Considerations

### Performance Schema (Currently ON)
- **Status**: Enabled
- **Overhead**: 5-10% performance impact
- **Benefits**: Detailed performance diagnostics
- **Recommendation**: Keep enabled for production monitoring
- **To disable if needed**: Set `performance_schema=OFF` and restart

### Large Buffer Pool (8GB)
- **Considerations**:
  - Takes longer to shut down cleanly (can be 1-2 minutes)
  - Memory pressure monitoring is critical
  - OOM killer risk if system runs low on memory
- **Mitigations**:
  - `innodb_buffer_pool_dump_at_shutdown=ON` saves state
  - `innodb_fast_shutdown=0` for clean shutdown (use during maintenance)
  - Monitor swap usage closely

### Connection Limits (200)
- **Risk**: Each connection can use up to 74MB
- **Total potential**: 14.8GB just for connections
- **Recommendation**: Monitor actual concurrent connections and adjust if needed
- **Query to check**: 
  ```sql
  SHOW STATUS LIKE 'Threads_connected';
  SHOW STATUS LIKE 'Max_used_connections';
  ```

## Production Monitoring Commands

### Check current InnoDB monitor status:
```sql
SELECT NAME, STATUS FROM INFORMATION_SCHEMA.INNODB_METRICS 
WHERE STATUS = 'enabled';
```

### Monitor buffer pool efficiency:
```sql
SHOW STATUS LIKE 'Innodb_buffer_pool_read%';
```

### Check for memory pressure:
```sql
SHOW ENGINE INNODB STATUS\G
```

### Monitor slow queries:
```sql
SELECT COUNT(*) FROM mysql.slow_log 
WHERE start_time > DATE_SUB(NOW(), INTERVAL 1 HOUR);
```

## When to Adjust Settings

### Enable InnoDB monitors when:
- Diagnosing performance issues
- Analyzing specific workload patterns
- During controlled performance testing

### Reduce innodb_flush_log_at_trx_commit to 2 when:
- Bulk loading data
- Running batch operations
- Performance is critical and small data loss is acceptable

### Reduce max_connections when:
- Actual concurrent connections are consistently < 50
- Memory usage is a concern
- To prevent connection flooding attacks

## Production Deployment Checklist

- [x] `innodb_monitor_enable` disabled
- [x] `innodb_flush_log_at_trx_commit=1` for data safety
- [x] Buffer pool persistence enabled
- [x] Slow query log enabled
- [ ] Monitoring alerts configured for:
  - High connection count
  - Low buffer pool hit rate
  - Excessive swap usage
  - Long running queries
- [ ] Backup strategy in place
- [ ] Tested rollback procedure

## Emergency Rollback

If performance issues occur:

1. **Quick performance boost** (temporary):
   ```sql
   SET GLOBAL innodb_flush_log_at_trx_commit = 2;
   ```

2. **Reduce connections** if memory pressure:
   ```sql
   SET GLOBAL max_connections = 100;
   ```

3. **Full rollback** to original 2GB configuration:
   ```bash
   cp /Users/kerby/Projects/Personal/writercenter/mysql/my.cnf.backup.[date] \
      /Users/kerby/Projects/Personal/writercenter/mysql/my.cnf
   docker compose restart mysql
   ```