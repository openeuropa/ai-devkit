---
name: oe-interview
description: Use before writing a new implementation, design or specification in an OpenEuropa repository, and when the developer asks to be interviewed about a plan or to have it challenged or stress-tested. Interviews the developer in rounds until no decision is left open - every question with a recommended answer, facts looked up rather than asked - then plays the decisions back and waits for a go. Proposes lasting decisions as wiki pages through oe-project-wiki.
---

# Interview before building

Nothing gets built on a silent assumption. Before a new implementation,
design or specification, interview the developer until every decision the
work depends on is settled and you both understand it the same way. Run
this after `oe-project-wiki` has been read for the area you are touching,
so the wiki's facts are already in hand.

## Size the work

Read the code and the wiki first. A decision is open when the request, the
code and the wiki leave more than one reasonable way to build it, and the
choice changes what gets built. If no decision is open (a label change, a
typo, a bug fix whose cause and fix are both obvious), say so in one line
and proceed.

## Facts and decisions

Facts are your job; decisions are the developer's.

- A fact is anything the code, the wiki, `composer.json`, the config or a
  tool can answer: which module is installed, which field exists, how a
  service is wired. Look it up, or hand the lookup to a sub-agent where the
  harness allows. State the fact you found instead of asking it.
- A decision is a choice between reasonable options that only the
  developer, the ticket or the product owner can make. Put each one to the
  developer.
- A lookup still running holds back only the questions that depend on its
  answer. Ask the rest now.

## Rounds

Map the open decisions as a tree: each decision can open the ones that
hang off it. A round asks every question whose prerequisites are already
settled. A question that depends on another open question waits for a
later round; name the questions you are holding so the developer sees
what comes next.

Number the questions. Give each one a recommended answer, and word the
question so "yes" accepts it. Use plain text:

```
Q1 - <title>: <the question, with the options when they can be named>
Recommended: <your answer, and why in one line>

Q2 - <title>: ...
Recommended: ...
```

Then wait for the answers. Answers can settle a decision, reopen one or add
new ones, so recompute the open questions after every answer. An unanswered
question stays open and comes back in the next round.

## Opt-out

If the developer says to stop and just build, stop asking, state the
recommended answers you will use, and proceed.

## Done

The interview is done when no decision is open. Play the agreed decisions
back as a short list, one line each, written so it can be pasted into the
ticket. Then wait for the developer's go before acting.

## Lasting decisions

A decision that would save the next person an investigation (why one
approach was chosen over another, a constraint that is not visible in the
code) outlives the ticket. At the end of the task, propose it through
`oe-project-wiki`. That skill knows whether the project keeps a wiki or uses
kenkeep, and how the page is shaped. Write it only after the developer says
yes. If the project has neither a wiki nor kenkeep, skip this.
