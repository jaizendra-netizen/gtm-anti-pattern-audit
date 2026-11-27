<?php
declare(strict_types=1);

namespace GtmAntiPatternAudit;

/**
 * The seven GTM anti-patterns and the standup test, as data plus a scorer.
 * No judgment is made by the code: a person answers yes or no per pattern, the code counts and reports.
 */
final class Audit
{
    /** @return array<int,array{id:string,name:string,symptom:string,heard:string,cure:string}> */
    public static function patterns(): array
    {
        return [
            [
                'id' => 'mql-theatre',
                'name' => 'MQL Theatre',
                'symptom' => 'Marketing reports MQL counts that revenue does not trust.',
                'heard' => '"We hit 1,200 MQLs this month, up 40 percent."',
                'cure' => 'Replace the MQL line with signals-acted-on and pipeline-influenced. If a number cannot be defended in a revenue meeting, stop reporting it. Add "of those, what percent became opportunities" to every report.',
            ],
            [
                'id' => 'persona-tax',
                'name' => 'Persona Tax',
                'symptom' => 'Elaborate persona docs and workshops, and sales improvises anyway.',
                'heard' => '"Marketing ran a persona workshop, sales does not use it."',
                'cure' => 'A one-page ICP brief tied to a specific signal, usable in thirty seconds.',
            ],
            [
                'id' => 'activity-olympics',
                'name' => 'Activity Olympics',
                'symptom' => 'SDR scoreboards measure dials, emails and calls, never qualified pipeline created.',
                'heard' => '"AE hit 80 dials and 200 emails this week, great work."',
                'cure' => 'Score signal-touched accounts with multi-thread reach instead. Stop counting dials.',
            ],
            [
                'id' => 'tetris',
                'name' => 'Tetris',
                'symptom' => 'Many point tools, none of them integrated, and the tax compounds monthly.',
                'heard' => '"We just bought this tool." (the fifth one this quarter)',
                'cure' => 'Audit the stack, cut thirty percent, pick the orchestration layer first, and buy point tools that feed it rather than bypass it.',
            ],
            [
                'id' => 'calendar-cosplay',
                'name' => 'Calendar Cosplay',
                'symptom' => 'Demos booked with anyone who will take one.',
                'heard' => '"Thirty-two demos booked." (half are not ICP)',
                'cure' => 'Add a fit score and a signal check to every demo, and disqualify before booking.',
            ],
            [
                'id' => 'founders-tunnel',
                'name' => "Founder's Tunnel",
                'symptom' => 'Only the founder can sell, so five AEs are hired and four fail.',
                'heard' => '"We hired AE number five, she will figure it out like the founder did."',
                'cure' => 'Record twenty founder calls, extract the objections, the discovery and the ICP fit. No AE hires before that exists.',
            ],
            [
                'id' => 'hope-based-outbound',
                'name' => 'Hope-Based Outbound',
                'symptom' => 'Spray more and something will land: no account hypothesis, volume over signal-fit.',
                'heard' => '"Send to all 5,000 accounts in the SaaS list, just see what hits."',
                'cure' => 'Require a documented "why now" per account. If you cannot write it in one sentence, do not queue it.',
            ],
        ];
    }

    /** @return string[] the four traits of an anti-pattern */
    public static function traits(): array
    {
        return [
            'It produces motion, not outcomes',
            'It survives because a metric moves',
            'Everyone senses something is off, nobody can point at it',
            'The next hire copies it because it looks like process',
        ];
    }

    /** @return array{count:int,band:string,verdict:string} */
    public static function band(int $count): array
    {
        if ($count === 0) {
            return ['count' => 0, 'band' => 'none', 'verdict' => 'None recognised in your standups.'];
        }
        if ($count <= 2) {
            return ['count' => $count, 'band' => 'healthy', 'verdict' => 'One to two is healthy: every team has some.'];
        }
        if ($count <= 4) {
            return ['count' => $count, 'band' => 'drag', 'verdict' => 'Three to four is drag: you are working harder for the same output.'];
        }
        return ['count' => $count, 'band' => 'borrowed time', 'verdict' => 'Five or more and your pipeline is running on borrowed time.'];
    }

    /**
     * @param array<string,bool> $answers pattern id => recognised
     * @return array{recognised:array<int,string>,unknown:array<int,string>,result:array{count:int,band:string,verdict:string}}
     */
    public static function score(array $answers): array
    {
        $ids = array_column(self::patterns(), 'id');
        $unknown = array_values(array_diff(array_keys($answers), $ids));
        $recognised = [];
        foreach ($ids as $id) {
            if (($answers[$id] ?? false) === true) {
                $recognised[] = $id;
            }
        }
        return ['recognised' => $recognised, 'unknown' => $unknown, 'result' => self::band(count($recognised))];
    }

    /** Parse a y/n style answer, null when unclear. */
    public static function yesNo(string $s): ?bool
    {
        $s = strtolower(trim($s));
        if (in_array($s, ['y', 'yes', 'true', '1'], true)) {
            return true;
        }
        if (in_array($s, ['n', 'no', 'false', '0'], true)) {
            return false;
        }
        return null;
    }

    public static function report(array $scored): string
    {
        $byId = [];
        foreach (self::patterns() as $p) {
            $byId[$p['id']] = $p;
        }
        $r = $scored['result'];
        $out = sprintf("Recognised %d of %d: %s\n%s\n", $r['count'], count($byId), $r['band'], $r['verdict']);
        foreach ($scored['unknown'] as $u) {
            $out .= "warning: unknown pattern id '$u' ignored\n";
        }
        foreach ($scored['recognised'] as $id) {
            $p = $byId[$id];
            $out .= sprintf("\n%s\n  Symptom: %s\n  Heard as: %s\n  Cure: %s\n", $p['name'], $p['symptom'], $p['heard'], $p['cure']);
        }
        $out .= "\nNobody on the team is doing anything wrong: each behaviour is someone executing their job description correctly.\n"
            . "The question is the system that produces it, not the people.\n";
        return $out;
    }
}
