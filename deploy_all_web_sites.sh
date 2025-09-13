#!/bin/bash

# CORE
cd /home/ayoub/projects || exit
git fetch origin
git reset --hard origin/master
git clean -df
echo "Update complete (CORE)!"


# TAWDIFE
cd /home/ayoub/projects/wp-content/themes/tawdifenet || exit
echo "Fetching latest changes..."
git fetch origin
git reset --hard origin/master
git clean -df
echo "Update complete (TAWDIFE)!"

# DOCTI
cd /home/ayoub/projects/wp-content/themes/docti || exit
git fetch origin
git reset --hard origin/master
git clean -df
echo "Update complete (DOCTI)!"

# nexthours core 
cd /home/abdessamed/nexthours || exit
git fetch origin
git reset --hard origin/master
git clean -df
echo "Update complete (NEXT-HOURS Core)!"

# next
cd /home/abdessamed/nexthours/wp-content/themes/next-hour || exit
git fetch origin
git reset --hard origin/master
git clean -df
echo "Update complete (NEXT-HOURS)!"
