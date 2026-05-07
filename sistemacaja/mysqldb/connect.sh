#!/bin/bash

docker run -it --network backend --rm mysql:8.0 mysql -hmysql_server -uroot -p
