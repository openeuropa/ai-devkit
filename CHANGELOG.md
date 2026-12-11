# Changelog

## Unreleased

- Skill: `oe-implementation-plan`, loaded by the working-style steering when
  a plan is asked for or the work is settled. It analyses the code, wiki and
  config and writes the ordered steps, each with a check, to
  `local_docs/<ticket>/IMPLEMENTATION.md` without implementing them.
- Skill: `oe-interview`, loaded by the working-style steering before a new
  implementation, design or specification. It interviews the developer in
  rounds until no decision is open and proposes lasting decisions through
  `oe-project-wiki`.
- Steering: the working-style test-first rule now says to build what the
  request asked for, not to "make the test pass". The test proves the change
  but does not set its scope; when passing it would take more than the
  request, the agent stops and says so.
- Docs: README "Using it" now states v3 is the default from Kiro CLI 3.0 and
  keeps the opt-in steps only for older 2.x CLIs. It also documents the
  `oe-automated-testing` skill and the reviewer's test review and secret-read
  denies, and notes the evals' CLI version.
- Skeleton: Composer plugin that requires `drupal/ai_best_practices`, points
  its skill sync at `.kiro/skills`, and places four steering files, the
  `oe-guardrail` PreToolUse hook and the `oe-reviewer` agent; seed skill
  `oe-project-wiki`; CI with an end-to-end smoke install.
