<?php

namespace App;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Extension;
use SilverStripe\Control\HTTPResponse;

class SitemapPageControllerExtension extends Extension
{
    private static $allowed_actions = ['index'];

    public function index(HTTPRequest $request)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        $pages = SiteTree::get()->filter(['ParentID' => 0, 'ShowInSitemap' => 1]);

        foreach ($pages as $page) {
            $xml .= $this->renderPageRecursive($page);
        }

        $xml .= '</urlset>';

        return HTTPResponse::create($xml)
            ->addHeader('Content-Type', 'application/xml; charset=utf-8');
    }

    private function renderPageRecursive(SiteTree $page): string
    {
        $xml = "  <url>\n";
        $xml .= "    <loc>{$page->AbsoluteLink()}</loc>\n";
        $xml .= "    <lastmod>{$page->dbObject('LastEdited')->Rfc3339()}</lastmod>\n";
        $xml .= "  </url>\n";

        $children = SiteTree::get()->filter(['ParentID' => $page->ID, 'ShowInSitemap' => 1]);

        foreach ($children as $child) {
            $xml .= $this->renderPageRecursive($child);
        }

        return $xml;
    }
}
