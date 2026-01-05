<?php

namespace {

    use App\ModelData\HeaderImageData;
    use SilverStripe\CMS\Model\SiteTree;
    use SilverStripe\Forms\CheckboxField;
    use SilverStripe\Forms\CompositeField;
    use SilverStripe\Forms\HTMLEditor\HTMLEditorConfig;
    use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
    use SilverStripe\Forms\TextField;

    use SilverStripe\Model\ArrayData;
    use SilverStripe\Model\List\ArrayList;
    use SilverStripe\SiteConfig\SiteConfig;
    use SilverStripe\Forms\TextareaField;
    use SilverStripe\Forms\DropdownField;
    use SilverStripe\Assets\Image;

    use SilverStripe\AssetAdmin\Forms\UploadField;
    use SilverStripe\TinyMCE\TinyMCEConfig;
    use SilverStripe\Versioned\Versioned;

    class Page extends SiteTree
    {
        private static $db = [
            'SubTitle' => 'Varchar(255)',
            'PreviewContent' => 'Text',
            'ShowSlider' => 'Boolean',
            'ShowContactCTA' => 'Boolean',

            'NavigationHeaderRight' => 'Boolean',
            'NavigationHeaderLeft' => 'Boolean',
            'NavigationFooter' => 'Boolean',

            //HEADER
            'HeaderImageSeoTitle' => 'Varchar(255)',

            //SEO
            'MetaTitle' => 'Varchar(255)',
            'MetaDescription' => 'Varchar(320)',
            'MetaRobots' => 'Varchar(32)',
            'CanonicalURL' => 'Varchar(255)',

            ///SCHEMA
            'SchemaTyp' => 'Varchar(255)',

            // Social Media
            'OpenGraphTitle' => 'Varchar(255)',
            'OpenGraphDescription' => 'Varchar(320)',
            'TwitterCardType' => 'Varchar(32)'
        ];

        private static $has_one = [
            'OpenGraphImage' => Image::class,
            'HeaderImage' => Image::class,
        ];

        private static array $owns = [
            'OpenGraphImage',
            'HeaderImage',
        ];

        private static $defaults = [
            'MetaRobots' => 'index, follow',
        ];

        public function getCMSFields()
        {
            $fields = parent::getCMSFields();

            $fields->removeByName([
                'NavigationHeaderLeft',
                'NavigationHeaderRight',
                'NavigationFooter',
                'Metadata',
                'MetaKeywords',
                'ExtraMeta',
                'OpenGraphTitle',
                'OpenGraphDescription',
                'TwitterCardType',
                'OpenGraphImage'
            ]);

            /*
            $config = TinyMCEConfig::create('custom');
            $config->setOption('content_css', 'mycustomresourcesdir/themes/glasaktiv/css/editor.css');
            */


            //$config->setOption('block_formats', 'Heading 2=h2;Heading 3=h3');
            //$config->setOption('toolbar', 'formatselect,bold,italic,link,undo,redo,insertdropdown');

            /*
            $config->setOption('plugins', 'link autolink lists code');
            $config->setOption('toolbar', 'link');

            $config->setOption('block_formats', 'Paragraph=p;Heading 2=h2;Heading 3=h3;');
            $config->setOption('valid_elements', 'a[href|title|target|class],p,strong,em');
            */

            /*
            $config->setOption('valid_elements', 'ul,li,p,strong,em,a[href|title],h2,h3,button');
            $config->setOption('extended_valid_elements', 'a[href|title|target|class],ul[class],li[class],button');


            $config->setOption('plugins', 'link lists code');
            $config->setOption('toolbar', '');*/



            $config = HTMLEditorConfig::create('custom');

            $config->setOption('content_css', 'mycustomresourcesdir/themes/glasaktiv/css/editor.css');


            // Enable the built-in SilverStripe dialog plugins (do not overwrite 'plugins')
            $config->enablePlugins([
                'ssmedia',
                'sslink',
                'image',
                'link',
                'lists',
                'code'
            ]);

            //$config->setButtonsForLine(1, ['formatselect', 'bold', 'italic', 'underline', 'ssmedia', 'sslink', 'link']);
            //$config->setButtonsForLine(2, ['bullist','numlist','blockquote','undo','redo']);

            $config->setOption('block_formats', 'Paragraph=p;Heading 2=h2;Heading 3=h3');

            $config->enablePlugins(['sslink', 'ssmedia', 'link', 'lists', 'image']);
            $config->setButtonsForLine(1, [ 'bold','italic','underline','image','link','unlink', 'ssmedia','sslink']);

            /*
            $config->setOption(
                'valid_elements',
                'p,strong,em,a[href|title|target|class],ul,li,h2,h3,button'
            );
            $config->setOption(
                'extended_valid_elements',
                'a[href|title|target|class],ul[class],li[class],button'
            );
            $config->setOption('plugins', 'link lists code image');

            $config->setOption('toolbar', 'formatselect,bold,italic,link,undo,redo,styleselect');
            */

            $htmlField = HTMLEditorField::create('Content');

            $fields->replaceField('Content', $htmlField);

            $fields->insertBefore(
                'Content',
                TextareaField::create('PreviewContent', 'Vorschau Content')
                    ->setRows(8) // Anzahl der sichtbaren Zeilen
                    ->setDescription('Hier kannst du normalen Text eingeben (kein HTML).')
            );
            $fields->insertBefore(
                'PreviewContent',
                TextField::create('SubTitle', 'Untertitel')
            );

            $fields->findOrMakeTab('Root.Header');
            $fields->addFieldsToTab('Root.Header', [
                UploadField::create('HeaderImage', 'Header Bild'),
                TextField::create('HeaderImageSeoTitle', 'Header Bild Seo Titel')
            ]);

            // UploadField konfigurieren
            $uploadField = UploadField::create('OpenGraphImage', 'OpenGraph Bild');
            $uploadField->setFolderName('Uploads/Banners');
            $uploadField->getValidator()->setAllowedExtensions(['jpg', 'jpeg', 'png', 'gif']);
            //$uploadField->setAllowedMaxFileNumber(2 * 1024 * 1024);

            // Tab SEO
            $fields->findOrMakeTab('Root.SEO');
            $fields->addFieldsToTab('Root.SEO', [
                TextField::create('MetaTitle', 'Meta Title'),
                TextareaField::create('MetaDescription', 'Meta Description'),
                DropdownField::create('MetaRobots', 'Meta Robots', [
                    'index, follow' => 'Indexieren & Links folgen',
                    'noindex, follow' => 'Nicht indexieren, Links folgen',
                    'index, nofollow' => 'Indexieren, aber Links nicht folgen',
                    'noindex, nofollow' => 'Nicht indexieren & Links nicht folgen',
                ])->setEmptyString('Standard (index, follow)'),
                TextField::create('CanonicalURL', 'Canonical URL'),
                TextField::create('SchemaTyp', 'Schema Typ'),

                /*
                TextField::create('OpenGraphTitle', 'OpenGraph Titel'),
                TextareaField::create('OpenGraphDescription', 'OpenGraph Beschreibung'),
                $uploadField,
                DropdownField::create('TwitterCardType', 'Twitter Card Typ', [
                    'summary' => 'Summary',
                    'summary_large_image' => 'Summary mit großem Bild'
                ])->setEmptyString('summary_large_image (Standard)')*/
            ]);

            $fields->findOrMakeTab('Root.Navigation');
            $fields->addFieldsToTab('Root.Navigation', [
                CompositeField::create(
                    CheckboxField::create('NavigationHeaderLeft', 'Links'),
                    CheckboxField::create('NavigationHeaderRight', 'Rechts'),
                )->setTitle('Header'),
                CompositeField::create(
                    CheckboxField::create('NavigationFooter', '')
                )->setTitle('Footer'),
            ]);

            $fields->findOrMakeTab('Root.Anzeigeoptionen');
            $fields->addFieldsToTab('Root.Anzeigeoptionen', [
                CheckboxField::create('ShowSlider', 'Slider anzeigen')
                    ->setDescription('Zeigt den Slider auf der Seite an.'),
                CheckboxField::create('ShowContactCTA', 'CTA Anzeigen')
                    ->setDescription('')
            ]);

            return $fields;
        }

        public function getHeaderImageOrFallback(): ?HeaderImageData
        {
            if ($this->HeaderImage()->exists()) {
                $seo = $this->HeaderImageSeoTitle ? $this->HeaderImageSeoTitle : '';
                return new HeaderImageData($this->HeaderImage(), $seo);
            }

            $siteConfig = SiteConfig::current_site_config();

            if ($siteConfig && $siteConfig->HeaderImage()->exists()) {
                $seo = $siteConfig->HeaderImageSeoTitle ? $siteConfig->HeaderImageSeoTitle : '';
                return new HeaderImageData($siteConfig->HeaderImage(), $seo);
            }

            return new HeaderImageData(
                Image::create(),
                ''
            );
        }

        public function getObjectPosition(int $imageID): string
        {
            $image = Image::get()->byID($imageID);
            if (!$image || !$image->exists()) {
                return '50% 50%';
            }

            // Prüfen: Wertebereich -1..1 oder 0..1
            $x = $image->FocusPointX;
            $y = $image->FocusPointY;

            // Wenn -1..1 → in 0..100% umwandeln
            if ($x < 0 || $x > 1 || $y < 0 || $y > 1) {
                $x = ($x + 1) / 2;
                $y = ($y + 1) / 2;
            }

            return sprintf('%.2f%% %.2f%%', $x * 100, $y * 100);
        }
    }
}
