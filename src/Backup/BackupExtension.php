<?php

declare(strict_types=1);

namespace SiloKit\Backup;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the backup module: `$kit->extension('backup')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class BackupExtension implements Extension
{
    public static function name(): string
    {
        return 'backup';
    }
}
