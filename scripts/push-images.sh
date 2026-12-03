#!/bin/bash

REGISTRY=registry.rc.nectar.org.au/curated-collections-private/
TAG=v2.0.1

# Note: if you are pushing for a specific project (ie this is a migration)
# then the repo names should be cc-$PROJECT-omeka-s and cc-$PROJECT_mariadb
#
# If you are pushing a general pair of images, they should be cc-omeka-s
# and cc-mariadb

OMEKA_IMAGE=omeka-s-linux-omeka-s-app:latest
MARIADB_IMAGE=omeka-s-linux-omeka-s-db:latest

OMEKA_REPO="${REGISTRY}cc-carceral-omeka-s:${TAG}"
MARIADB_REPO=${REGISTRY}cc-carceral-mariadb:${TAG}

docker tag "$OMEKA_IMAGE" "${OMEKA_REPO}"
docker push "${OMEKA_REPO}"

docker tag "$MARIADB_IMAGE" "${MARIADB_REPO}"
docker push "${MARIADB_REPO}"
