# GitHub. Fetch

All GitHub data-fetching steps. Use `gh` CLI for every call.

**Auth:** two modes, resolved once in Step 1 and reused for every call below.
- **`pat` mode**. `$GITHUB_PAT` is set. Every `gh` call is prefixed with `GH_TOKEN=$GITHUB_PAT`. Required for `--comment` and `--history`.
- **`session` mode**. `$GITHUB_PAT` is unset and neither `--comment` nor `--history` was passed. Every `gh` call runs unprefixed, relying on whatever account is already authenticated via `gh auth login` on this machine. History updates and posting require PAT mode. Reading existing feedback during a normal review also works in session mode.

---

### Step 1. Resolve auth mode and repo identity

Check PAT is set using this exact command (keep it identical every run so it stays allowlisted):

```bash
echo "PAT set: $([ -n "$GITHUB_PAT" ] && echo yes || echo no)"
```

**If PAT is set**. `auth_mode = pat`. Skip ahead to resolving the repo below.

**If PAT is not set:**

- If `post_comments` or `update_history` is true, stop immediately. do not fall back to a `gh` session for either:

  > `--comment` and `--history` require `$GITHUB_PAT`. Add it to `.claude/settings.local.json` under `"env": { "GITHUB_PAT": "ghp_..." }`, or rerun without `--comment`/`--history` to use your local `gh` session instead.

- Otherwise (neither flag was requested), check for an authenticated `gh` session using this exact command (keep it identical every run so it stays allowlisted):

  ```bash
  gh auth status &>/dev/null && echo "gh session: yes" || echo "gh session: no"
  ```

  - If authenticated. `auth_mode = session`. Continue to resolving the repo below.
  - If not authenticated, stop immediately:

    > Neither `$GITHUB_PAT` nor an authenticated `gh` session is available. Either add `$GITHUB_PAT` to `.claude/settings.local.json` under `"env"`, or run `gh auth login`.

Resolve repo owner and name (prefix with `GH_TOKEN=$GITHUB_PAT` in `pat` mode, omit the prefix in `session` mode):

```bash
gh repo view --json owner,name -q '.owner.login + "/" + .name'
```

Returns `Owner/Repo`.

---

### Steps 2–4. Fetch PR metadata, diffs, and reviewer history in parallel

Steps 2, 3, and 4 only depend on `{owner}/{repo}` from Step 1. Issue whichever of these are needed as parallel tool calls in a single batch. Step 3 requires a `pr_number` and is skipped entirely in history-only mode (no PR number given); Step 2 runs only if `post_comments` is true (which itself requires a `pr_number`); Step 4 reads feedback on every full review and runs repository-wide when `update_history` is true. Use the `GH_TOKEN=$GITHUB_PAT`-prefixed form in `pat` mode, the unprefixed form in `session` mode.

**Step 2. PR metadata**

**Skip entirely if `post_comments` is false.** Nothing in the base review (Steps 5–7) reads PR title, body, or author. only `commit_id`, needed for Step 8's inline comments. Since `--comment` already forces `pat` mode back in Step 1, this step only ever runs in `pat` mode:

```bash
GH_TOKEN=$GITHUB_PAT gh api repos/{owner}/{repo}/pulls/{pr_number} \
  --jq '{commit_id: .head.sha}'
```

Capture `commit_id` (head SHA). required in Step 8 to post inline comments.

**Step 3. Changed files with diffs**

**Skip entirely if no `pr_number` was given (history-only mode).** There is no PR to diff.

Prefix with `GH_TOKEN=$GITHUB_PAT` in `pat` mode, omit the prefix in `session` mode:

```bash
gh api "repos/{owner}/{repo}/pulls/{pr_number}/files?per_page=100" \
  --paginate \
  --jq '[.[] | {filename, status, patch}]' > /tmp/pr-{pr_number}-files.json

jq 'length' /tmp/pr-{pr_number}-files.json
```

Print the `jq 'length'` count as the total file count. Skip files where `patch` is null or absent (binary files, pure renames). Process every file. do not stop early. If the combined diff is too large, process in batches of 10.

**Step 4. Developer feedback**

For every full review, read [feedback.md](feedback.md) and inspect replies on the current PR before reporting findings. This read-only step uses the resolved auth mode, including session mode. With `--history`, also follow that reference to refresh repository-scoped decisions. In history-only mode, inspect repository history without fetching a specific PR diff.
