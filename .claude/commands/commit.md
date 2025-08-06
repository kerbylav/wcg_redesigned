# Commit All Uncommitted Changes $ARGUMENTS

**ULTRATHINK**: This command helps create clean, conventional commits with proper linting and validation.

## Workflow

1. **Code Linting** (Required First Step)
    - Run `./vendor/bin/pint` to ensure code formatting standards
    - Wait for completion before proceeding

2. **Change Analysis**
    - Review all uncommitted changes
    - Generate a conventional commit message with a concise summary of modifications

3. **Special File Monitoring**
    - **CLAUDE.md Changes**: Always compare with the previous version when changes are detected
    - If significant changes are found, present a diff and wait for user approval before committing

4. **Commit Creation**
    - Otherwise, use standard `git commit` which runs all pre-commit hooks

## Usage Examples

```bash
# Standard commit with validation
/commit
```

## Output Requirements

- Use conventional commit format (feat:, fix:, docs:, etc.)
- Include a brief, bulleted list of key changes
- Highlight any breaking changes or important modifications

## Important Notes

- Linting with Pint is mandatory before any commit operations
- CLAUDE.md file changes require manual review and approval
- All commit messages should be clear and descriptive
