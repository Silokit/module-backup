# silokit/module-backup: Backup

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `backup` (`$kit->extension('backup')`) |
| **Composer** | `silokit/module-backup` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 5 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-backup`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.5; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Coordinate backup creation, retention, verification and the restore-point inventory, with encryption keys that can be recovered without the server being backed up.

## 2. What this module must achieve

- Backup policy and schedules
- Database and object-storage backup coordination
- Encryption and key-reference requirements
- Backup integrity verification
- Restore-point catalogue
- Retention and deletion
- Restore testing evidence

## 3. Scope and ownership

Backup schedules, backup records and the restore-point catalogue.

## 4. Non-responsibilities

- Restore authority and the money gate: Core keeps them and this module plugs in through Core’s `Restorer` port (D31 C4)

## 5. Consumers

`module-disaster-recovery`, Core’s restore flow, `silokit/cloud`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('backup')`), and `silokit module install backup` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-database` and `module-storage` contracts
- Core `Restorer` port

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `backup.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `BackupExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Proposed: `backup.completed`, `backup.verification_failed`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Key material never lives only on the source server or in a repository; plaintext keys are never committed.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Backup records in the Hub. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

A backup that fails verification is never listed as a restore point; a restore drill succeeds from the catalogue alone.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Backup/BackupExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.5.
2. Define the backup and restore-point schemas
3. Agree the handoff to Core’s `Restorer`
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- Key-management system choice
- Every interface below is proposed until it is approved in `Silokit/contracts`.
