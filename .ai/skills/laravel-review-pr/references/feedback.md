# Developer feedback

## Read existing discussions

Use the authenticated `gh` account established in GitHub fetch. Fetch the current PR's inline comments and conversation comments with pagination. Retain IDs, authors, bodies, reply-parent IDs, URLs, paths, and commit IDs so replies remain attached to their original findings. Inspect review summaries when they clarify a decision. Do not filter authors by organization name or a hardcoded username.

For `--history`, retrieve repository review comments with pagination and preserve PR identity. Keep original findings for context but distinguish generated comments from independent developer feedback. Identify automation from bot metadata, explicit markers, or established account provenance; do not assume a human account is always manual or always automated. If provenance is uncertain, repetition alone is insufficient evidence for a rule.

## Assess replies

Classify the discussion using both replies and relevant code:

| Outcome | Review behavior |
| --- | --- |
| Accepted and fixed | Verify the fix at the reviewed commit and omit the obsolete finding. |
| Intentional project decision | Preserve the explained behavior within its stated scope. |
| Disputed or false positive | Verify the contested claim; omit it when disproven. |
| Deferred or ignored | Silence is not rejection. Recheck the issue and acknowledge an explicit deferral without inventing an exception. |
| Unresolved disagreement | Keep the uncertainty visible locally; post only a claim independently supported by code. |

A developer explanation can establish intent, but it cannot by itself disprove a security or correctness defect. Verify what changed since the discussion before repeating or suppressing a finding. Explicit existing static-analysis exceptions are project context, not proof that the suppressed code is correct.

## Persist only with --history

Use `references/decisions/{owner}/{repo}.md` relative to this skill directory. Create a file only when supported decisions exist. Read only the current repository's file during reviews. Never transfer its exceptions to another repository automatically.

For each entry record: decision, scope, rationale, original finding URL, developer reply URL, evidence checked, and review date. A clear maintainer decision may establish a narrow exception. A general convention inferred from repetition needs independent human evidence from at least three distinct PRs. Generated comments, unresolved disputes, and repeated comments on one PR do not meet that threshold.

Update an existing entry when newer evidence supersedes it, preserving source links. Print new, updated, skipped, and uncertain counts. With no qualifying evidence, leave files unchanged. Existing decisions without provenance must be revalidated before use.
