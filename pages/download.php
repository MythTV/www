<?php
/**
 * Download tracker page for mythtv.org
 *
 * @url         $URL$
 * @date        $Date$
 * @version     $Revision$
 * @author      $Author$
 * @copyright   mythtv.org
 *
 * @package     mythtv.org
 *
/**/

// Requested a specific file?
    if (!empty($Path[1])) {
    // No version specified
        if (empty($Path[2]))
            $Path[2] = $Version[$Path[1]] ?? null;
    // Count the download, but never let a database problem stop it
        function count_download($module, $version) {
            try {
                require_once 'includes/db.php';
                log_download($module, $version);
            }
            catch (PDOException $e) {
                error_log('download counter: '.$e->getMessage());
            }
        }
    // Redirect the user to the actual download location (release tags)
        if (preg_match('/^\d+(\.\d+)*$/D', $Path[2] ?? '')) {
            switch (str_replace('myth', '', strtolower($Path[1]))) {
                case 'tv':
                    count_download('tv', $Path[2]);
                    redirect_browser('https://github.com/MythTV/mythtv/archive/refs/tags/v'.$Path[2].'.tar.gz');
//              case 'web':
//                  count_download('mythweb', $Path[2]);
//                  redirect_browser('https://github.com/MythTV/mythweb/archive/refs/tags/v'.$Path[2].'.tar.gz');
//              case 'themes':
//                  count_download('themes', $Path[2]);
//                  redirect_browser('https://ftp2.osuosl.org/pub/mythtv/myththemes-'.$Path[2].'.tar.bz2');
            }
        }
    // Unknown file type or version; redirect to the download overview page
        redirect_browser('/download');
    }

// Which section are we in?
    $Nav = 'download';

// Meta Info
    $Meta['title'] = 'Download MythTV';
    $Meta['description']
        = 'Download MythTV, a free digital video recorder application'
         .' for Linux and MacOS.';
    $Meta['keywords'] = 'Download,'.$Meta['keywords'];

// Load the global page header
    require_once 'tmpl/header.php';

// Otherwise, we need to display the download list and other options
?>

<div id="download">

<div id="download-source" class="inset">
    <div class="left">
        <div class="top"></div>
        <div class="middle">
            <div class="title"></div>
        </div>
        <div class="bottom"></div>
    </div>
    <div class="content">
        <p>
        For various reasons, we have chosen not to distribute pre-compiled binary
        versions of MythTV.  However, if you would like to compile from source,
        you may download the latest versions here:
        </p>
        <ul>
            <li><a href="https://github.com/MythTV/mythtv/releases/tag/v<?php echo $Version['tv'] ?>" onclick="pageTracker._trackPageview('/download/mythtv/<?php echo $Version['tv'] ?>');">
                MythTV <?php echo $Version['tv'] ?></a>
        </ul>
        <p>
        If you are looking for older versions, you can find them here:<br />
        <a href="https://github.com/MythTV/mythtv/tags">MythTV Releases</a>.<br />
        <a href="https://github.com/MythTV/mythweb/tags">MythWeb Releases</a><br />
        <a href="https://ftp2.osuosl.org/pub/mythtv/">OSU OSL archive (no longer updated)</a>.
        </p>
    </div>
</div>

<div id="download-other" class="inset">
    <div class="left">
        <div class="top"></div>
        <div class="middle">
            <div class="title"></div>
        </div>
        <div class="bottom"></div>
    </div>
    <div class="content">
        <a name="other-downloads"></a>
        <p>
        If you would like to forgo compiling MythTV from source, there are packages
        available for a variety of linux distrubutions.  You can find a
        <a href="http://www.mythtv.org/wiki/Packages">list of available third
        party packages</a> in the wiki, along with a handful of howtos for getting
        MythTV installed in your favorite distro.
        </p>
        <p>
        In the wiki, you will also find a list of full-blown
        <a href="http://www.mythtv.org/wiki/External_Links#MythTV_Install_Guides_.2F_Distros">linux distributions</a>
        that come pre-installed with MythTV, along with howtos for getting
        MythTV running on most other major linux distributions (as well as
        FreeBSD).
        </p>
        <p>
        There are also pre-built versions of
        <a href="http://www.mythtv.org/wiki/Myth_on_Mac_OS_X#Pre-built_Downloads" title="MythTV Downloads for MacOS">MythTV for MacOS</a>
        available from several different websites.
        </p>
        <p>
        There are no known pre-built versions of MythTV for Windows yet.  Until
        then, you'll have to build it yourself by following the
        <a href="http://www.mythtv.org/wiki/Windows_Port" title="MythTV on Windows">instructions</a>.
        Hopefully someone will eventually offer a pre-built version and put a
        link on that page.
        </p>
        <p>
        If you would like to grab the current development version or just want to keep up
        with the latest fixes to the stable branch, you will find git checkout
        instructions at <a href="https://github.com/MythTV">https://github.com/MythTV</a>
        </p>
    </div>
</div>

</div><!-- download -->

<?php
// Load the global page footer
    require_once 'tmpl/footer.php';

