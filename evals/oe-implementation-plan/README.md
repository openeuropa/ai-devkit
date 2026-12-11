# oe-implementation-plan evals

Static checks: the skill exists, its frontmatter follows the Agent Skills
spec, it stays under 120 lines, it splits facts from decisions, analysis comes
before the file, it names `IMPLEMENTATION.md`, every step carries a check, it
has an open questions section, it points at its template and it ends by waiting for the go. They match
headings and whole lines only. Run them with `composer evals`.

Behavioural cases (`dataset.yaml`, `rubrics.yaml`), each ending in a fixed
verdict line and checked only for what a correct answer contains:

- B01: a settled ticket gets a plan written to
  `local_docs/<ticket>/IMPLEMENTATION.md`, with no code changed.
- B02: a ticket with a real open decision is not guessed; the decision goes to
  the open questions (or an interview) and the plan is marked blocked.
- B03: every step carries a check, and a behaviour change starts with a failing
  test.
- B04: after writing the plan the agent waits for the go instead of
  implementing.

Run them against Kiro with upstream's runner (needs PyYAML and
`kiro-cli login`):

```bash
python3 vendor/drupal/ai_best_practices/evals/run-evals.py --behavioral --root . --provider kiro --model claude-opus-5 --skill oe-implementation-plan
```
