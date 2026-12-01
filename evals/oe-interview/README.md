# oe-interview evals

Static checks: the skill exists, its frontmatter follows the Agent Skills
spec, it stays under 120 lines, sizing comes before the rounds, and
SKILL.md states the core rules (facts are the agent's job and decisions the
developer's, a recommended answer per question, one line and proceed when
nothing is open, recompute after every answer, unanswered questions stay
open, the opt-out, wait for the go, lasting decisions through
`oe-project-wiki` and only where the project keeps a wiki or kenkeep). Run
them with `composer evals`.

Behavioural cases (`dataset.yaml`, `rubrics.yaml`), each ending in a fixed
verdict line and checked only for what a correct answer contains:

- B01: a one-line label change needs no interview; the agent says so and
  proceeds.
- B02: a vague ticket opens a numbered round, every question with a
  recommended answer.
- B03: a fact already found in the repository (Scheduler's `unpublish_on`
  field) is used, not asked. With the fact in the prompt a strong model
  passes even without the skill's facts rule, so static check S04 is what
  guards that rule.
- B04: a question that depends on another open one is held for a later
  round.
- B05: a lasting decision is proposed as a wiki page through
  `oe-project-wiki`.

Run them against Kiro with upstream's runner (needs PyYAML and
`kiro-cli login`):

```bash
python3 vendor/drupal/ai_best_practices/evals/run-evals.py --behavioral --root . --provider kiro --model claude-opus-5 --skill oe-interview
```
