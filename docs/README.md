# Мастерская писателей Documentation

Welcome to the Мастерская писателей documentation. This guide provides comprehensive information about the Мастерская писателей platform, its architecture, and development practices.

## Documentation Structure

### Core Documentation

1. **[Health Monitoring](HEALTH_MONITORING.md)**
   - Docker health checks
   - Service monitoring
   - Troubleshooting unhealthy services

### Background Task Processing

Complete documentation for Мастерская писателей's background task systems:

1. **[Background Tasks Overview](background-tasks/overview.md)**
   - Task processing architecture
   - PHP cron implementation
   - Quick reference guide

2. **[System Comparison](background-tasks/comparison.md)**
   - Available task systems
   - Implementation strategies

### Infrastructure Services

Documentation for Docker-based infrastructure services:

1. **[Image Optimizer Service](services/image-optimizer.md)**
   - Automatic image optimization
   - JPEG, PNG, and GIF compression
   - Scheduled processing with configurable settings
   - Resource-friendly operation

2. **[Log Rotation Service](services/log-rotation.md)**
   - Automatic log file rotation
   - Configurable retention policies
   - Prevents disk space issues

### Configuration

1. **[Environment Variables Reference](configuration/environment-variables.md)**
   - Complete list of all configuration options
   - Volume path customization
   - Service-specific settings
   - Example configurations for dev/prod

## Quick Links

### Getting Started
- [Quick Reference](QUICK_REFERENCE.md) - Common commands and operations
- [CLAUDE.md](../CLAUDE.md) - AI assistant guidelines
- Docker setup and configuration
- Development environment

### Operations
- [Maintenance Mode](operations/maintenance-mode.md) - How to activate maintenance mode during migrations
- Service management
- Log file locations
- Database maintenance

### Development
- Plugin development
- Task executor creation
- API reference

## Key Concepts

### Background Processing
Мастерская писателей uses PHP cron for background task processing:
- Handles core operations (email, imports, sync)
- Scheduled tasks via Docker container

### Docker Services
All services run as Docker containers:
- `image-optimizer` - Automatic image optimization
- `php-cron` - Scheduled PHP tasks
- Health monitoring via lock file freshness

### Monitoring
- Log files in `/src/logs/`
- Database tables for task tracking
- Docker health checks for automatic recovery

## Contributing

When adding new documentation:
1. Follow the existing structure
2. Include practical examples
3. Add cross-references to related docs
4. Update this README with new sections

## Need Help?

- Check [Background Tasks Overview](background-tasks/overview.md) for task processing
- Review [Health Monitoring](HEALTH_MONITORING.md) for service issues
- Consult task-specific guides for implementation details