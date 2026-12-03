---
name: silokit-module-backup
description: Use when an app needs: Backup schedules, verification, restore points and independent key recovery. Not yet built (skeleton).
---

1. Reach this module only through Core: `$kit->extension('backup')`. Never import its classes.
2. It is a skeleton. Don't call anything beyond the Registry entry until its contracts exist.
3. It does not own: Restore authority and the money gate (Core, D31 C4).
