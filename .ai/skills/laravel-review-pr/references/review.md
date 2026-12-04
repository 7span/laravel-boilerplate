# Review guidance

## Evidence and project conventions

Read applicable repository instructions, manifests, PR intent, and sibling code. Explicit project requirements override generic preferences. A convention from another repository is not evidence here.

Retrieve the PR head SHA with `gh api repos/{owner}/{repo}/pulls/{pr_number}` for both local and posting modes. Verify claims against source at that SHA using the contents API, including callers, traits, parents, and custom query helpers. Local files are evidence only when they match that commit without working changes. A failed lookup means incomplete evidence, not a missing symbol.

For each candidate, identify the triggering input, code location, and concrete consequence. Apply the feedback assessment before reporting. Confirm uncertain language behavior against the installed version or a minimal isolated reproduction. A diff cannot prove whether a formatter or developer inserted a directive.

## Diff locations

Review changed behavior using surrounding code, and anchor inline findings to added lines. Parse hunk headers to initialize the new-file line number. Added and context lines increment it; deleted lines and diff metadata do not. Within a patch hunk, a line starting with `+` is an addition even when its content begins with `++`.

## Severity and output

- Error: demonstrated correctness, security, runtime, or materially scaling performance defect.
- Warning: a supported project requirement violation with an explained consequence.
- Suggestion: optional readability or style improvement. Do not present these as runtime failures.

Print a table with Type, File, Line, and Comment, sorted by severity, file, and line. Wrap code symbols in backticks. End with counts by severity and files reviewed. In posting mode, print the summary instead of duplicating every posted comment.

Report skipped files, unavailable patches, and missing context. Say the PR has no findings only when coverage is complete. Keep unsupported hypotheses out of posted findings. Never interpret silence, a merged PR, or a resolved thread as proof of correctness.
