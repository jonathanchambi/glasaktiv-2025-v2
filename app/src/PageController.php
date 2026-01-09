<?php

namespace {

    use App\ContactPage;
    use App\HomePage;
    use SilverStripe\Assets\Image;
    use SilverStripe\CMS\Controllers\ContentController;
    use SilverStripe\CMS\Model\SiteTree;
    use SilverStripe\i18n\i18n;
    use SilverStripe\Model\ArrayData;
    use SilverStripe\Model\List\ArrayList;
    use SilverStripe\Model\List\PaginatedList;
    use SilverStripe\Model\List\SS_List;
    use SilverStripe\SiteConfig\SiteConfig;
    use SilverStripe\View\Requirements;

    /**
     * @template T of Page
     * @extends ContentController<T>
     */
    class PageController extends ContentController
    {
        /**
         * An array of actions that can be accessed via a request. Each array element should be an action name, and the
         * permissions or conditions required to allow the user to access it.
         *
         * <code>
         * [
         *     'action', // anyone can access this action
         *     'action' => true, // same as above
         *     'action' => 'ADMIN', // you must have ADMIN permissions to access this action
         *     'action' => '->checkAction' // you can only access this action if $this->checkAction() returns true
         * ];
         * </code>
         *
         * @var array
         */
        private static $allowed_actions = [];

        protected function init()
        {
            parent::init();

            $this->setLanguageFromUrlOrBrowser();

            Requirements::css(
                'mycustomresourcesdir/themes/glasaktiv/css/fonts.css',
                'all'
            );
            Requirements::css(
                'mycustomresourcesdir/themes/glasaktiv/css/fontawesome/css/all.min.css',
               'all'
            );

            $cssFiles = [
                'mycustomresourcesdir/themes/glasaktiv/css/normalize.css',
                'mycustomresourcesdir/themes/glasaktiv/css/photoswipe.css',
                'mycustomresourcesdir/themes/glasaktiv/css/photoswipe-dynamic-caption-plugin.css',
                'mycustomresourcesdir/themes/glasaktiv/css/slick.css',



                'mycustomresourcesdir/themes/glasaktiv/css/style.css',
                'mycustomresourcesdir/themes/glasaktiv/css/cookie.css',
            ];

            Requirements::combine_files(
                'combined.css', // Name der gebündelten Datei
                $cssFiles
            );

            $jsFiles = [
                'mycustomresourcesdir/themes/glasaktiv/js/jquery.js',
                'mycustomresourcesdir/themes/glasaktiv/js/slick.js',
                //'mycustomresourcesdir/themes/glasaktiv/js/photoswipe.esm.js',
                //'mycustomresourcesdir/themes/glasaktiv/js/photoswipe-lightbox.esm.js',
                //'mycustomresourcesdir/themes/glasaktiv/js/photoswipe-dynamic-caption-plugin.esm.min.js',
                'mycustomresourcesdir/themes/glasaktiv/js/main.js',

                'mycustomresourcesdir/themes/glasaktiv/js/contact.js',
                'mycustomresourcesdir/themes/glasaktiv/js/cookie.js',
            ];
            Requirements::combine_files(
                'combined.js', // Name der gebündelten Datei
                $jsFiles
            );
            //Requirements::css('themes/glasaktiv/css/style.css');
            //Requirements::javascript('themes/glasaktiv/js/main.js');
            // You can include any CSS or JS required by your project here.
            // See: https://docs.silverstripe.org/en/developer_guides/templates/requirements/
        }

        public function Home()
        {
            return HomePage::get()->first();
        }

        public function Contact()
        {
            return ContactPage::get()->first();
        }

        public function CurrentPageType() {
            // Prüfen, ob die Seite ein DataRecord hat
            $record = $this->dataRecord ?? null;

            if ($record && isset($record->ClassName)) {
                $className = $record->ClassName;
            } else {
                // Fallback: Controller-Klasse selbst verwenden
                $className = get_class($this);
            }

            // Namespace entfernen
            return basename(str_replace('\\', '/', $className));
        }

        public function NavigationHeaderLeft()
        {
            // Nur sichtbare Seiten auf erster Ebene
            return Page::get()->filter([
                'ParentID' => 0,
                'ShowInMenus' => 1,
                'NavigationHeaderLeft' => 1
            ])
                ->sort('Sort');
        }

        public function NavigationHeaderRight()
        {
            return Page::get()->filter([
                'ParentID' => 0,
                'ShowInMenus' => 1,
                'NavigationHeaderRight' => 1
            ])
                ->sort('Sort');
        }

        public function NavigationFooter()
        {
            return Page::get()->filter([
                'ParentID' => 0,
                'ShowInMenus' => 1,
                'NavigationFooter' => 1
            ])
                ->sort('Sort');
        }


        private function normalizeList($list): array
        {
            if ($list instanceof PaginatedList) {
                return iterator_to_array($list->getIterator());
            }

            if ($list instanceof SS_List) {
                return $list->toArray();
            }

            if (is_array($list)) {
                return $list;
            }

            return [];
        }

        function isOddAndGreaterThanOne(int $int): bool {
            return $int > 1 && $int % 2 !== 0;
        }

        public function getRowsForList($list, ?bool $IsDynamicRows = false, int $maxPerRow = 3)
        {
            $rows = [];
            /*
            $colsLayouts = [
                1 => [[12]],
                2 => [[6, 6]],
                3 => [[4, 4, 4]],
                4 => [[3, 3, 3, 3]],
                5 => [[6, 6], [4, 4, 4]],
                6 => [[4, 4, 4], [4, 4, 4]],
                7 => [[4, 4, 4], [3, 3, 3, 3]],
                8 => [[3, 3, 3, 3], [3, 3, 3, 3]],
                9 => [[4, 4, 4], [4, 4, 4], [4, 4, 4]],
                10 => [[4, 4, 4], [4, 4, 4], [3, 3, 3, 3]]
            ];*/

            $list =  $this->normalizeList($list);

            if (!$IsDynamicRows) {
                for ($i = 0; $i < count($list); $i += $maxPerRow) {
                    $currentCount = count($list) - $i;
                    $colWidth = intval(12 / $maxPerRow);
                    $countFill = min($currentCount, $maxPerRow);
                    $rows[] = array_fill(0, $countFill, $colWidth);
                }
            } else {
                //$list = $list->toArray();
                $count = count($list);

                // Feste Layouts für 1–12 Items
                /*
                if ($count <= 10) {
                    $rows = $colsLayouts[$count] ?? [];
                } else {*/
                    // Fallback für >12 Items
                    $itemsLeft = $count;
                    while ($itemsLeft > 0) {
                        // Standard-Reihe: max. 4 Items
                        $itemsInRow = min($maxPerRow, $itemsLeft);

                        // Prüfen, ob die letzte Reihe alleine stehen würde
                        if ($itemsLeft > $maxPerRow && ($itemsLeft % $maxPerRow) == 1) {
                            // Letztes Item würde allein stehen → vorherige Reihe verkleinern
                            $itemsInRow = $maxPerRow - 1; // 3+1 = 4 → letzte Reihe bekommt 2 Items
                        } elseif ($itemsLeft > $maxPerRow && ($itemsLeft % $maxPerRow) == 2) {
                            $itemsInRow = $maxPerRow - 1; // um letzte Reihe nicht allein zu lassen
                        } elseif ($itemsLeft > $maxPerRow && ($itemsLeft % $maxPerRow) == 3) {
                            $itemsInRow = $maxPerRow - 1; // letzte Reihe bekommt 3 Items
                        }

                        // Alle Items in dieser Reihe haben gleiche Breite
                        $colWidth = intval(12 / $itemsInRow);
                        $row = array_fill(0, $itemsInRow, $colWidth);

                        $rows[] = $row;
                        $itemsLeft -= $itemsInRow;
                    }
                //}
            }

            // Items den Rows zuordnen und ArrayData nutzen
            $finalRows = [];
            $itemIndex = 0;
            foreach ($rows as $rowCols) {
                $rowItems = new ArrayList();
                foreach ($rowCols as $colWidth) {
                    if (!isset($list[$itemIndex]))  {
                        break;
                    }

                    $isFirst = ($itemIndex === 0);
                    $isLast  = ($itemIndex === count($list) - 1);
                    $isOdd   = (($itemIndex + 1) % 2 !== 0);
                    $isEven  = !$isOdd;

                    $rowItems->push(new ArrayData([
                        'Item' => $list[$itemIndex],
                        'Col'  => "col-".$colWidth,
                        'Index' => $itemIndex + 1,
                        'IsFirstGlobal' => $isFirst,
                        'IsLastGlobal' => $isLast,
                        'IsOddGlobal'   => $isOdd,
                        'IsEvenGlobal'  => $isEven
                    ]));
                    $itemIndex++;
                }
                $finalRows[] = new ArrayData([
                    'Row' => $rowItems
                ]);
            }

            return new ArrayList($finalRows);
        }

        public function paginated($elements): PaginatedList
        {
            $request = $this->getRequest();
            $searchQuery = $request->getVar('Search');

            // 🔹 Hole alle Children dieser Seite

            // 🔹 Wenn ein Suchbegriff vorhanden ist → filtere
            if ($searchQuery) {
                $elements = $elements->filterAny([
                    'Title:PartialMatch'   => $searchQuery,
                    'PreviewContent:PartialMatch' => $searchQuery,
                    'Content:PartialMatch' => $searchQuery,
                ]);
            }

            // 🔹 Paginate die (ggf. gefilterten) Children
            $paginatedList = PaginatedList::create($elements, $request);
            $paginatedList->setPageLength($this->PageSize != null && $this->PageSize  > 0  ? $this->PageSize: 4);

            return $paginatedList;
        }


        public function getPhoneNumberTel($phone): string
        {
            if (!$phone) {
                return '';
            }

            // Alles außer Zahlen und + entfernen
            return preg_replace('/[^0-9+]/', '', $phone);
        }

        public function getBrowserLang(): string
        {
            return substr($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '', 0, 2) ?? 'de';
        }

        private function setLanguageFromUrlOrBrowser(): void
        {
            $browserLang = $this->getBrowserLang();
            switch ($browserLang) {
                case 'de':
                    i18n::set_locale('de_DE');
                    break;
                case 'en':
                    i18n::set_locale('en_US');
                    break;
                case 'fr':
                    i18n::set_locale('fr_FR');
                    break;
                case 'es':
                    i18n::set_locale('es_ES');
                    break;
                default:
                    i18n::set_locale('de_DE');
                    break;
            }
        }
    }
}
