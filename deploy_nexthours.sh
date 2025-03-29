#!/bin/bash

# Navigate to your project directory (update this path)
cd /home/ayoub/tawdife.net-v2/wp-content/themes/next-hour || exit

echo "Fetching latest changes..."
git fetch origin

echo "Resetting to latest master..."
git reset --hard origin/master

echo "Cleaning up untracked files..."
git clean -df

echo "Update complete (NEXT-HOURS)!"
