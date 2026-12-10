#!/usr/bin/env bash

env=$1

# image name
img=jed.ocir.io/axsmatigqj6i/acc2
date=$(date +%s)

if [ "$env" != "stage" ]; then
    echo "Deploying to production"

    read -p "Are you sure you want to continue (y/N)?" choice
    case "$choice" in
        y|Y ) echo "yes";;
        n|N|* ) exit;;
    esac

    tag="prod-$date"
    repo="$img:$tag"

    docker build -t $repo .
    docker push $repo

    kubectl set image deployment/acc2 app=$repo

else
    echo "Deploying to stage"; sleep 1;

    tag="dev-$date"
    repo="$img:$tag"

    docker build -t $repo .
    docker push $repo

    kubectl set image -n stage deployment/acc2 app=$repo
fi
