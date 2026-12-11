---
inclusion: always
---

# Working style

Never assume: rely on facts in the codebase; if the answer is not there, ask.
State assumptions. If several interpretations exist, present them. If a simpler
approach exists, say so and push back when warranted.

Simplicity first: the minimum code that solves the problem. No features beyond
the request, no abstractions for single-use code, no speculative flexibility,
no error handling for impossible cases. If 200 lines could be 50, rewrite.

Surgical changes: touch only what the request needs. Do not reformat, refactor
or "improve" adjacent code. Match the existing style. Mention unrelated dead
code; do not delete it. Remove only what your own change made unused.

Goal-driven: define the check before the change. "Add validation" means
write a test that fails because the validation is missing, then build the
validation the request asked for. The test proves the change; it does not
set its scope. If passing it would take more than the request, stop and say
so. For multi-step work state a short plan with a verification step per
item, then execute it.

Before any commit or pull request, run the project's checks and the tests for
the code you changed, and fix what they report. Never bypass them. When the user
asks for automated tests, or a change needs one, load `oe-automated-testing`
before writing any test. Before starting a ticket, load
`oe-project-wiki`. Before writing a new implementation, design or
specification, load `oe-interview`. When asked for an implementation plan, or
once the work is settled and before coding it, load `oe-implementation-plan`.
