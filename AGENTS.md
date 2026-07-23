# AGENTS.md — Web POS Development Instructions

## Project Objective

Build a reliable web-based Point of Sale, inventory, purchasing, sales, finance, and accounting system.

The application will initially be used internally, but its architecture must support future SaaS commercialization and multiple companies.

## Required Technology

- Backend: Laravel
- Frontend: Next.js with TypeScript
- Database: PostgreSQL
- Cache and queues: Redis
- Styling: Tailwind CSS
- Development environment: Docker Compose
- API style: REST API
- Authentication: Laravel Sanctum

Do not replace these technologies without explicit approval.

## Current Scope

The current application is web-based only.

Do not build:

- Native Android applications
- Native iOS applications
- Desktop applications
- Offline synchronization
- Multi-region deployment
- Microservices

The first version must use a modular monolith architecture.

## Development Principles

1. Plan before coding.
2. Work on only one phase or module at a time.
3. Do not implement unrelated features.
4. Do not use mock data as a substitute for working backend integration.
5. Keep business logic out of controllers and UI components.
6. Use service classes for transactional business logic.
7. Use database transactions for critical operations.
8. Add automated tests for every important business rule.
9. Do not declare a task complete while tests or static analysis fail.
10. Update project documentation whenever business behavior changes.

## Multi-Company Rules

All company-owned business records must include `company_id`.

Where applicable, records must also include:

- `outlet_id`
- `warehouse_id`
- `created_by`
- `updated_by`

Every query, mutation, export, report, and API endpoint must enforce company isolation.

A user from one company must never be able to read, modify, export, or infer another company's data.

Add automated tenant-isolation tests.

## Financial Data Rules

- Never use floating-point types for currency.
- Use PostgreSQL `numeric` or equivalent precise decimal types.
- Calculate financial totals in the backend.
- Never trust totals, prices, tax, discount, cost, or change values submitted by the frontend.
- Store transaction item snapshots so historical documents remain unchanged after master data updates.
- Currency defaults to Indonesian rupiah.
- Default display format: `Rp1.000.000`.

## Inventory Rules

- All stock changes must create immutable stock-movement records.
- Do not update stock balances without a corresponding stock movement.
- Current stock balances may be cached in a stock-balance table for performance.
- Stock movements are the audit source of truth.
- Use row-level locking or another concurrency-safe mechanism during checkout and stock posting.
- Prevent duplicate inventory posting.
- Store quantities in base units.
- Preserve the transaction unit and conversion rate as snapshots.

## Accounting Rules

- Use double-entry accounting.
- Every posted journal must have equal total debit and credit.
- Posted journals cannot be edited directly.
- Corrections must use reversal and replacement entries.
- Operational transactions should generate journals automatically.
- Journal creation and operational posting must happen inside the same database transaction.
- Failed journal creation must roll back the operational transaction.
- Every automatic journal must keep its source type and source ID.

## Transaction Status Rules

Use explicit lifecycle statuses.

Do not infer document status only from payment amounts or timestamps.

Posted, cancelled, returned, or reversed documents must preserve a complete audit trail.

Hard deletion of operational transactions is prohibited.

## Security Requirements

Apply:

- Authentication
- Authorization policies
- Role-based permissions
- Input validation
- Tenant isolation
- Rate limiting
- Secure session handling
- CSRF protection
- File validation
- Audit logging
- Idempotency protection for critical write operations

Do not expose internal stack traces or sensitive configuration to clients.

Do not commit credentials or secret values.

## Backend Structure

Prefer this flow:

```text
Route
→ Controller
→ Form Request
→ Policy
→ Application Service
→ Domain or supporting services
→ Model and database
→ API Resource
```

Controllers should remain thin.

Do not introduce repositories unless they solve a clear problem.

## Frontend Structure

Separate:

- Route pages
- Features
- Reusable UI components
- API client
- Query hooks
- Forms
- Validation schemas
- Types
- Formatting utilities

Do not place accounting, inventory, tax, or pricing calculations solely in the frontend.

## Testing Requirements

At minimum, add tests for:

- Authentication
- Authorization
- Company isolation
- Product creation
- Stock opening balance
- Stock movement posting
- POS checkout
- Concurrent stock deduction
- Sales return
- Purchase receipt
- Moving-average cost
- Automatic accounting journal
- Journal debit-credit balance
- Transaction rollback
- Idempotency

Run relevant tests after every change.

Before marking a phase complete, run:

- Backend tests
- Frontend tests
- Type checking
- Linting
- Production build
- Database migrations from a clean database

## Agent Workflow

Before making changes:

1. Read `AGENTS.md`.
2. Read the relevant documents in `/docs`.
3. Read the active task in `/tasks`.
4. Inspect the existing implementation.
5. State the implementation plan.
6. Identify migration and compatibility risks.

During implementation:

1. Work only within the active task scope.
2. Commit changes in small logical units when version control is available.
3. Run tests after meaningful changes.
4. Do not silently change business rules.
5. Record decisions in documentation.

After implementation:

1. Summarize files changed.
2. Explain important business behavior.
3. Report tests executed and results.
4. Report unresolved risks or limitations.
5. Update the active task checklist.
6. Stop before starting another phase.

## Definition of Done

A task is complete only when:

- Its acceptance criteria are met.
- Database constraints are present.
- Authorization is implemented.
- Company isolation is enforced.
- Error handling is implemented.
- Automated tests pass.
- Static analysis and type checking pass.
- Documentation is updated.
- No unrelated feature was added.
- Remaining limitations are disclosed.

## Required Communication

Never state that something works without running the relevant verification.

When verification cannot be performed, state exactly what was not verified.

Do not hide errors, skipped tests, or incomplete requirements.
