<?php
/**
 * Database connection routines.  For simplicity, this is only sqlite for now.
 *
 * @url         $URL$
 * @date        $Date$
 * @version     $Revision$
 * @author      $Author$
 * @copyright   MythTV
 *
 * @package     mythtv.org
/**/

/**
 * @global  object  $db
 * @name    $db
/**/
    global $db;
// db_file used to come from "setenv" in the Apache config.  Open the
// database read-write but never create it: a missing file must fail
// instead of silently counting into a new, empty database.
    $db_file = $_SERVER['db_file'] ?? '/opt/www/web-db/mythtv.sqlite';
    $db = new PDO('sqlite:'.$db_file, null, null, array(
        PDO::ATTR_ERRMODE           => PDO::ERRMODE_EXCEPTION,
        PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READWRITE,
        ));

/**
 * Log a download attempt
 *
 * @param string $module  Module name
 * @param string $version Version string
/**/
    function log_download($module, $version) {
        global $db;
        $params = array(
            intVal(time() / (60*60*24)),    // Round to the nearest day
            $module,
            $version
            );
        $sh = $db->prepare('
            UPDATE  downloads
            SET     count=count+1
            WHERE   date    = ?
                AND module  = ?
                AND version = ?
            ');
        $sh->execute($params);
        if ($sh->rowCount() != 1) {
            $sh = $db->prepare('
                INSERT INTO downloads
                        (count,date,module,version)
                VALUES  (1,?,?,?)
                ');
            $sh->execute($params);
            #if ($sh->rowCount() != 1) {
            #    echo "\n\nerror!";
            #    print_r($sh->errorInfo());
            #    exit;
            #}
        }
    }
