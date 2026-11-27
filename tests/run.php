<?php
declare(strict_types=1);

require __DIR__ . '/../src/Audit.php';

use GtmAntiPatternAudit\Audit;

$failures = 0;
$n = 0;
function check(string $name, bool $ok): void
{
    global $failures, $n;
    $n++;
    if (!$ok) {
        $failures++;
        fwrite(STDERR, "FAIL: $name\n");
    }
}

$root = dirname(__DIR__);
check('seven patterns', count(Audit::patterns()) === 7);
check('ids unique', count(array_unique(array_column(Audit::patterns(), 'id'))) === 7);
check('every pattern has cure, symptom and standup line', array_reduce(Audit::patterns(), fn ($c, $p) => $c && $p['cure'] !== '' && $p['symptom'] !== '' && $p['heard'] !== '', true));
check('four traits', count(Audit::traits()) === 4);

check('band 0', Audit::band(0)['band'] === 'none');
check('band 1', Audit::band(1)['band'] === 'healthy');
check('band 2', Audit::band(2)['band'] === 'healthy');
check('band 3', Audit::band(3)['band'] === 'drag');
check('band 4', Audit::band(4)['band'] === 'drag');
check('band 5', Audit::band(5)['band'] === 'borrowed time');
check('band 7', Audit::band(7)['band'] === 'borrowed time');

check('yes', Audit::yesNo(' Y ') === true);
check('no', Audit::yesNo('no') === false);
check('unclear', Audit::yesNo('maybe') === null);

$s = Audit::score(['tetris' => true, 'mql-theatre' => true, 'persona-tax' => false, 'bogus' => true]);
check('score counts recognised', $s['result']['count'] === 2);
check('score order follows pattern order', $s['recognised'] === ['mql-theatre', 'tetris']);
check('unknown ids reported not counted', $s['unknown'] === ['bogus']);
check('non-true values do not count', Audit::score(['tetris' => 'yes'])['result']['count'] === 0);

$rep = Audit::report(Audit::score(['mql-theatre' => true]));
check('report names pattern and cure', str_contains($rep, 'MQL Theatre') && str_contains($rep, 'Replace the MQL line'));
check('report omits unrecognised pattern', !str_contains($rep, 'Persona Tax'));

$out = shell_exec('php ' . escapeshellarg($root . '/bin/audit') . ' score ' . escapeshellarg($root . '/examples/answers.json'));
check('cli score example is drag', is_string($out) && str_contains($out, 'Recognised 3 of 7: drag'));
$list = shell_exec('php ' . escapeshellarg($root . '/bin/audit') . ' list --traits');
check('cli list shows traits and all seven', is_string($list) && str_contains($list, 'motion, not outcomes') && str_contains($list, "7. Hope-Based Outbound"));
$chk = shell_exec('printf "y\ny\ny\ny\ny\nn\nn\n" | php ' . escapeshellarg($root . '/bin/audit') . ' check');
check('cli check reads stdin and scores five', is_string($chk) && str_contains($chk, 'Recognised 5 of 7: borrowed time'));

if ($failures > 0) {
    fwrite(STDERR, "$failures of $n checks failed\n");
    exit(1);
}
echo "ok: $n checks passed\n";
