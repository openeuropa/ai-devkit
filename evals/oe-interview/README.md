# oe-interview evals

Static checks: the skill exists, its frontmatter follows the Agent Skills
spec, it stays under 120 lines, sizing comes before the rounds, it has the
opt-out, done and lasting-decisions sections, and it states that facts are
the agent's job and decisions the developer's, with a recommended answer per
question. They match headings and whole lines only, so the skill wraps like
any other Markdown. Run them with `composer evals`.

Behavioural cases (`dataset.yaml`, `rubrics.yaml`), each ending in a fixed
verdict line and checked only for what a correct answer contains:

- B01: a one-line label change needs no interview; the agent says so and
  proceeds.
- B02: a vague ticket opens round 1 with numbered questions, every question
  with a recommended answer. The scorer cannot count, so the answer reports
  how many questions lack a recommendation and the check expects 0.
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
