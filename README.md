# gtm-anti-pattern-audit

A PHP command-line version of the **standup test** from the post
[GTM Anti-Patterns: Seven Failures Nobody Bothered to Name](https://www.onegtmlab.dev/blog/gtm-anti-patterns-seven-failures-nobody-bothered-to-name).
The post's argument is that "our pipeline is weak" is a mood you cannot assign, while "we are running MQL Theatre" is a problem
statement with a symptom, a root cause and a first action. This tool holds the seven named patterns, how each sounds when you hear
it in a standup, and its cure, and it scores how many your team recognises. PHP 8.0+, no dependencies.

## The seven patterns

`mql-theatre`, `persona-tax`, `activity-olympics`, `tetris`, `calendar-cosplay`, `founders-tunnel`, `hope-based-outbound`
(print them with `bin/audit list`; `bin/audit list --traits` adds the four traits that mark an anti-pattern: it produces motion
not outcomes, it survives because a metric moves, everyone senses something is off but nobody can point at it, and the next hire
copies it because it looks like process).

## Use

Answer yes or no for each pattern, as you heard it in your own team's standups:

```bash
bin/audit check
```

or keep the answers in a file (`{"pattern-id": true|false}`) and score it:

```bash
bin/audit score examples/answers.json
```

```
Recognised 3 of 7: drag
Three to four is drag: you are working harder for the same output.

MQL Theatre
  Symptom: Marketing reports MQL counts that revenue does not trust.
  Heard as: "We hit 1,200 MQLs this month, up 40 percent."
  Cure: Replace the MQL line with signals-acted-on and pipeline-influenced. ...
```

The bands are the post's: one to two recognised is healthy (every team has some), three to four is drag, five or more means the
pipeline is running on borrowed time. The report prints the cure only for the patterns you recognised. The code never decides
whether a pattern is present: a person answers, the tool counts, so the judgment stays with someone who has heard the standup.
Unknown pattern ids in a file are reported and ignored.

## Test

```bash
php tests/run.php
```

MIT licensed.
