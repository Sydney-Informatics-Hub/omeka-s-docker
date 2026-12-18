#!/usr/bin/env bash

set -euo pipefail


# clean up any old build images
docker compose -f docker-compose-build.yml down \
	--volumes

# create the output dirs as the current user before they're bind-mounted,
# otherwise Docker creates them owned by root

mkdir -p init-db omeka-s/assets/php-init

# so that build-entrypoint.sh can chown its outputs back to us

export HOST_UID=$(id -u)
export HOST_GID=$(id -g)

docker compose -f docker-compose-build.yml up \
	--build \
	--abort-on-container-exit 

mv init-db/init-db.sql mariadb/

