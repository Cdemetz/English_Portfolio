#!/usr/bin/env bash
# Copies the website, with its PHP libraries, to the "production" branch.
# Started by .github/workflows/deploy.yml, from the root of the project.
set -euo pipefail

version=$(git log -1 --format="%h %s")
site=$(mktemp -d)

# The "production" branch, in its own temporary folder
git fetch origin production
git worktree add --detach "$site" FETCH_HEAD

# Same files as the project, without what is useless online
rsync --archive --delete \
  --exclude=/.git --exclude=/.github --exclude=/.env --exclude=/tests --exclude=/phpunit.xml \
  ./ "$site/"

cd "$site"
sed -i '/^\/vendor$/d' .gitignore # online, the libraries are part of the site
git add --all
if git diff --cached --quiet; then
  echo "Nothing new to publish."
else
  git -c user.name="github-actions[bot]" \
    -c user.email="41898282+github-actions[bot]@users.noreply.github.com" \
    commit --quiet --message "Deploy $version"
  git push origin HEAD:production
fi
