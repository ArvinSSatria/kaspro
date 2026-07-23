# Development Rules

## Controllers

- Maximum 100 lines
- No business logic
- No DB transaction
- No validation

## Validation

- Form Request only

## Business Logic

- Service Layer only

## Response

- API Resource only

## Database

- DB::transaction for multi-step operations

## Queries

- Never use Model::all()
- Always paginate()

## Models

- No business logic

## Authorization

- Policy only

## Tests

- Every feature must include:
  - happy path
  - validation
  - authorization
  - tenant isolation

## Phase Rule

- Never implement features outside the current phase.
