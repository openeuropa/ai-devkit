---
name: oe-implementation-plan
description: Use when the developer asks for an implementation plan, or after the work is settled (a ticket, or the playback of an oe-interview) and before any code is written in an OpenEuropa repository. Analyses what has to be implemented, looks the facts up in the code, the wiki and the config, and writes the ordered steps to an IMPLEMENTATION.md file, each step with its check. Writes the plan only; does not implement it.
---

# Implementation plan

Turn a settled piece of work into a file the developer can review, correct
and execute step by step. The plan is the output. Do not change code,
config or tests while writing it.

## Inputs

1. The ticket text, or the playback of an `oe-interview`. Run
   `oe-project-wiki` first, so the wiki pages for the area are in hand.
2. If a decision is still open (more than one reasonable way to build it, and
   the choice changes what gets built), do not guess. Run `oe-interview`
   first, or list it under "Open questions" in the plan.

## Analyse

Facts are your job; decisions are the developer's. Look up, do not ask:

- which modules, services, config and tests already exist for the area;
- what the project's conventions and wiki say about it;
- which checks the project runs (phpcs, phpstan, the test types).

Read the code the change will touch, and the code that calls it. Name real
files, services and config ids. A step that says "update the relevant
service" is not a step.

## The file

Write `local_docs/<ticket>/IMPLEMENTATION.md`, using the ticket key for
`<ticket>` (a short slug when there is none). If the file exists, ask before
replacing it. Do not commit it unless the project asks you to.

Start from `references/implementation-template.md`: copy it, fill every
section, and delete the placeholder text. Keep its headings and their order:

1. `# <ticket>: implementation plan`, then `Source:` with the ticket or
   interview it came from.
2. `## Decisions`: the settled choices, one line each.
3. `## Open questions`: what the developer must answer before step 1, or
   `None`.
4. `## Files`: a table of file, action (create or change) and why.
5. `## Steps`: numbered, in the order they should be done. Each step has:
   - `Change`: what to do, naming the files and ids;
   - `Check`: how to know it worked, a test or command. A behaviour change
     starts with the test that fails, as in the working-style steering.
6. `## Risks`: what could go wrong or break elsewhere, and what is not
   covered.
7. `## Out of scope`: what the ticket does not ask for.

## Rules

- Every step stays within the request. If a step needs more than the ticket
  asked, move it to "Open questions".
- One concern per step, so each step can be checked and committed alone.
- Test steps follow `oe-automated-testing`.
- Quote commands exactly as the project runs them (for example through the
  project's Docker Compose stack, with its `rtk` prefix when it has one).
- Mark anything you could not verify as an assumption, in the step.
- Leave no placeholder (`<...>`) in the finished file.

## Done

Tell the developer where the file is, summarise it in a few lines, and list
the open questions. Then wait for a go before implementing any step.
