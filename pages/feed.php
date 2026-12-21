<?php
/**
 * Print an Atom or RSS feed of the news archive.
 *
 * @url         $URL$
 * @date        $Date$
 * @version     $Revision$
 * @author      $Author$
 * @copyright   MythTV
 *
 * @package     mythtv.org
 *
/**/

// Load the news display engine
    require_once 'includes/news.php';

// And the RSS/Atom libraries
    require_once 'includes/FeedItem.php';
    require_once 'includes/FeedWriter.php';

// Load recent news headers
    $news = load_recent_news(10);

// Type of feed?
    $feed_type = ATOM;
    if (array_key_exists('rss', $_GET)) {
        $feed_type = RSS2;
    }

// Item ids are based on the original http:// links (with the double slash).
// Keep using those, so that feed readers don't show every old item as new.
    $base_url    = 'https://www.mythtv.org';
    $id_base_url = 'http://www.mythtv.org/';
    $description = 'Recent news about MythTV and related topics.';

// Create a new feed
    $Feed = new FeedWriter($feed_type);
    $Feed->setTitle('MythTV.org News');
    $Feed->setLink($base_url.'/');
    $Feed->setSelfLink($base_url.($feed_type == RSS2 ? '/feed?rss' : '/feed'));
    if ($feed_type == ATOM) {
        $Feed->setChannelElement('id', FeedWriter::uuid($id_base_url, 'urn:uuid:'));
        $Feed->setChannelElement('subtitle', $description);
        $Feed->setChannelElement('author', array('name' => 'MythTV Developers'));
    }
    else {
        $Feed->setDescription($description);
    }

// Add the loaded news items
    $updated = 0;
    foreach ($news as $post) {
        $item = $Feed->createNewItem();

        $item->setTitle($Topics[$post['topic']].':  '.$post['title']);
        $item->setDate($post['date']);

        $item->setLink($base_url.$post['url']);
        if ($feed_type == ATOM) {
            $item->addElement('id', FeedWriter::uuid($id_base_url.$post['url'], 'urn:uuid:'));
        }
        else {
            $item->addElement('guid', $id_base_url.$post['url'], array('isPermaLink' => 'false'));
        }
        $item->setContent($post['content']);

        $Feed->addItem($item);

        $post_time = is_numeric($post['date']) ? (int)$post['date'] : strtotime($post['date']);
        $updated   = max($updated, $post_time);
    }
    if ($feed_type == ATOM) {
        $Feed->setChannelElement('updated', date(DATE_ATOM, $updated));
    }

// Send it to the browser
    $Feed->generateFeed();
