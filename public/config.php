<?php
# -*- coding: utf-8 -*-
##
##     Copyright (c) 2010 Benjamin Ortuzar Seconde <bortuzar@gmail.com>
##
##     This file is part of APNS.
##
##     APNS is free software: you can redistribute it and/or modify
##     it under the terms of the GNU Lesser General Public License as
##     published by the Free Software Foundation, either version 3 of
##     the License, or (at your option) any later version.
##
##     APNS is distributed in the hope that it will be useful,
##     but WITHOUT ANY WARRANTY; without even the implied warranty of
##     MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
##     GNU General Public License for more details.
##
##     You should have received a copy of the GNU General Public License
##     along with APNS.  If not, see <http://www.gnu.org/licenses/>.
##
##
## Configuration for the legacy APNS push scripts and the admin panel.
## No credentials live in this file. Values come from, in order:
##   1. config.local.php (created by scripts/setup-local.sh, gitignored)
##   2. environment variables (docker-compose passes them)
##   3. safe defaults for a fresh local install
##

if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
    return;
}

define('DBHOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DBNAME', getenv('DB_DATABASE') ?: 'ishto');
define('DBUSERNAME', getenv('DB_USERNAME') ?: 'ishto');
define('DBPASSWORD', getenv('DB_PASSWORD') ?: '');

// Google Maps / geocoding key used by the profile address lookup.
define('GOOGLE_API_KEY', getenv('GOOGLE_API_KEY') ?: '');

//Certificate folder
$certificateFolder = 'certificates';
