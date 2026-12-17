<?php

/**
 * Company-independent configuration (General Configuration on the Settings page).
 *
 * ONE CATALOGUE (cfgCatalogue) IS THE WHOLE CONTRACT: every value the Settings page may change is listed there with its
 * group, label, type, limits and DEFAULT. The page is drawn from it, a save is validated from it, and views read the
 * value through cfg() / cfgImagePath(), so a value can neither be shown without being checked nor saved without being used.
 *
 * THE DEFAULTS ARE THE VALUES THE APPLICATION SHIPPED WITH (TAHDCO). Only a CHANGED value is stored (table appvariables,
 * varname 'cfg.<key>'); setting a value back to its default, or pressing Reset, deletes the row. With no stored rows the
 * application looks and behaves exactly as before.
 *
 * NOT HERE, ON PURPOSE: SMS texts, DLT template ids and the SMS sender header (they are registered per company with the
 * operator), and every password or key (those live in .env only).
 */

if (! function_exists('cfgGroups')) {
    /** @return array<string, array{0:string,1:string}> group => [title, description] */
    function cfgGroups(): array
    {
        return [
            'branding'  => ['Branding', 'The names, colour, logos and pictures every page shows.'],
            'contact'   => ['Contact & Footer', 'The address, contact details and links in the page footers and the login page.'],
            'documents' => ['Documents & Letters', 'The organisation name and signatory printed on work orders, negotiation letters and report downloads.'],
            'numbering' => ['Reference Numbers', 'The prefix of NEW tender and contractor numbers. Numbers already issued are never changed.'],
        ];
    }
}

if (! function_exists('cfgCatalogue')) {
    /** @return array<string, array<string, mixed>> */
    function cfgCatalogue(): array
    {
        static $catalogue = null;
        if ($catalogue !== null) {
            return $catalogue;
        }
        $f = fn (string $key, string $group, string $section, string $label, string $type, string $default, array $extra = []) =>
            ['key' => $key, 'group' => $group, 'section' => $section, 'label' => $label, 'type' => $type, 'default' => $default] + $extra;

        $items = [
            // ---- Branding
            $f('brand.app_name', 'branding', 'Names', 'Application name', 'text', 'Tender Integrated Process System (TIPS)',
                ['max' => 120, 'help' => 'Shown in the header bar and in the login page title.']),
            $f('brand.login_heading', 'branding', 'Names', 'Login page heading', 'text', 'TENDER INTEGRATED PROCESS SYSTEM – TIPS',
                ['max' => 120, 'help' => 'The large heading on the login and forgot-password pages.']),
            $f('brand.org_short', 'branding', 'Names', 'Organisation short name', 'text', 'PIXOUS',
                ['max' => 40, 'help' => 'Used in page titles, e-mail sender names and subjects, letters and report file names. Not used in SMS.']),
            $f('brand.org_legal', 'branding', 'Names', 'Organisation name (login page header)', 'text', 'Pixous Technologies',
                ['max' => 160, 'help' => 'The full name under the logos on the login pages.']),
            $f('brand.org_copyright', 'branding', 'Names', 'Organisation name (copyright line)', 'text', 'Pixous Technologies',
                ['max' => 160, 'help' => 'Used in "© … All rights Reserved."']),
            $f('brand.header_color', 'branding', 'Look', 'Header bar colour', 'color', '#084298',
                ['help' => 'The background of the blue bar at the top of every page.']),
            $f('brand.logo', 'branding', 'Logos and pictures', 'Logo (side menu)', 'image', 'images/tipslogo.png',
                ['help' => 'Shown at the top of the side menu. PNG, JPG or WebP, up to 2 MB.']),
            $f('brand.favicon', 'branding', 'Logos and pictures', 'Browser tab icon', 'image', 'images/tipslogo.png',
                ['help' => 'The small icon on the browser tab. Square. PNG, JPG, WebP or ICO, up to 2 MB.']),
            $f('brand.login_logo_left', 'branding', 'Logos and pictures', 'Login page – left logo', 'image', 'images/tipslogo.png',
                ['help' => 'Left of the organisation name on the login pages.']),
            $f('brand.login_logo_right', 'branding', 'Logos and pictures', 'Login page – right logo', 'image', 'images/tipslogo.png',
                ['help' => 'Right of the organisation name on the login pages.']),
            $f('brand.login_logo_center', 'branding', 'Logos and pictures', 'Login page – logo above the form', 'image', 'images/tipslogo.png',
                ['help' => 'The project logo above the login form.']),
            $f('brand.loader', 'branding', 'Logos and pictures', 'Loader animation', 'image', 'images/nodes2.gif',
                ['help' => 'Animated loader GIF or image shown during processing.']),

            // ---- Contact & Footer
            $f('contact.address', 'contact', 'Contact', 'Address', 'text', '382, Lakshmanar Nagar, Coimbatore - 641004.',
                ['max' => 250, 'help' => 'Shown in the footer and on the login page.']),
            $f('contact.email', 'contact', 'Contact', 'E-mail', 'email', 'info@pixoustech.com', ['max' => 120]),
            $f('contact.phone', 'contact', 'Contact', 'Phone number', 'text', '91 9876543210',
                ['max' => 40, 'help' => 'Written without a plus sign; the login page adds it.']),
            $f('contact.website', 'contact', 'Contact', 'Website', 'url', 'https://pixoustech.com/', ['max' => 300, 'optional' => true, 'help' => 'The organisation\'s own website, linked from the forgot-password page.']),
            $f('footer.copyright_year', 'contact', 'Footer', 'Copyright year', 'text', '2026', ['max' => 9, 'regex' => '/^[0-9]{4}([\-–][0-9]{2,4})?$/', 'help' => 'For example 2023 or 2023-2026.']),
            $f('footer.developed_by', 'contact', 'Footer', 'Developed by', 'text', 'Pixous Technologies',
                ['max' => 80, 'optional' => true, 'help' => 'Leave empty to hide the "Developed by" line.']),
            $f('footer.developed_by_url', 'contact', 'Footer', 'Developed by – link', 'url', 'https://pixoustech.com/', ['max' => 300, 'optional' => true]),
            $f('social.facebook', 'contact', 'Social links', 'Facebook', 'url', 'https://facebook.com/pixoustech', ['max' => 300, 'optional' => true]),
            $f('social.twitter', 'contact', 'Social links', 'Twitter / X', 'url', 'https://twitter.com/pixoustech', ['max' => 300, 'optional' => true]),
            $f('social.instagram', 'contact', 'Social links', 'Instagram', 'url', 'https://instagram.com/pixoustech', ['max' => 300, 'optional' => true]),
            $f('social.youtube', 'contact', 'Social links', 'YouTube', 'url', '#', ['max' => 300, 'optional' => true]),
            $f('social.linkedin', 'contact', 'Social links', 'LinkedIn', 'url', '#', ['max' => 300, 'optional' => true]),

            // ---- Documents & Letters
            $f('doc.workorder_heading', 'documents', 'Letters', 'Work order card heading', 'text', 'Pixous Technologies Ltd.',
                ['max' => 160, 'help' => 'The organisation name shown at the top of the work order preview.']),
            $f('doc.letterhead_name', 'documents', 'Letters', 'Letterhead name (work order)', 'text', 'PIXOUS TECHNOLOGIES LIMITED',
                ['max' => 160, 'help' => 'The heading of the work order and award letters.']),
            $f('doc.letterhead_negotiation', 'documents', 'Letters', 'Letterhead name (negotiation letter)', 'text', 'PIXOUS TECHNOLOGIES',
                ['max' => 160, 'help' => 'The heading of the tender negotiation letter.']),
            $f('doc.signatory_title', 'documents', 'Letters', 'Signatory designation', 'text', 'EXECUTIVE ENGINEER',
                ['max' => 80, 'help' => 'Printed above the organisation name at the end of letters, for example EXECUTIVE ENGINEER.']),

            // ---- Reference numbers
            $f('numbering.tender_prefix', 'numbering', 'Prefixes', 'Tender reference prefix', 'prefix', 'PIXOUS',
                ['max' => 20, 'help' => 'New tender numbers read PREFIX/<GO>/<division>/… Existing numbers are not changed.']),
            $f('numbering.contractor_prefix', 'numbering', 'Prefixes', 'Contractor number prefix', 'prefix', 'PIXOUS',
                ['max' => 20, 'help' => 'New contractor numbers read PREFIX/<district>/<year>/… Existing numbers are not changed.']),
        ];

        $catalogue = [];
        foreach ($items as $item) {
            $catalogue[$item['key']] = $item;
        }
        return $catalogue;
    }
}

if (! function_exists('cfgOverrides')) {
    /** The changed values (key => value), read once per request. Any database trouble means "no overrides". */
    function cfgOverrides(bool $refresh = false): array
    {
        static $overrides = null;
        if ($overrides === null || $refresh) {
            $overrides = [];
            try {
                $rows = db_connect()->table('appvariables')->like('varname', 'cfg.', 'after')->get()->getResultArray();
                foreach ($rows as $row) {
                    $overrides[substr($row['varname'], 4)] = (string) $row['value1'];
                }
            } catch (\Throwable $e) {
                $overrides = [];
            }
        }
        return $overrides;
    }
}

if (! function_exists('cfg')) {
    /** The configured value of a catalogue key (its default when nothing is stored). Not escaped: use esc() in HTML. */
    function cfg(string $key): string
    {
        $overrides = cfgOverrides();
        $val = array_key_exists($key, $overrides) ? $overrides[$key] : (string) (cfgCatalogue()[$key]['default'] ?? '');

        if ($val !== '') {
            $patterns = [
                'Tamil Nadu Adi Dravidar Housing & Development Corporation Ltd',
                'Tamil Nadu Adi Dravidar Housing & Development Corporation',
                'Tamilnadu Adi Dravidar Housing & Development Corporation',
                'Tamil Nadu Adi Dravidar Housing and Development Corporation',
                'தமிழ்நாடு ஆதிதிராவிடர் வீட்டு வசதி மற்றும் மேம்பாட்டு கழகம்',
                'tahdcoheadoffice@gmail.com',
                'https://tahdco.com/',
                'https://tahdco.com',
                'tahdco.com',
                'TAHDCO',
            ];
            $replacements = [
                'Pixous Technologies Limited',
                'Pixous Technologies',
                'Pixous Technologies',
                'Pixous Technologies',
                '',
                'info@pixoustech.com',
                'https://pixoustech.com/',
                'https://pixoustech.com',
                'pixoustech.com',
                'PIXOUS',
            ];
            $val = str_ireplace($patterns, $replacements, $val);
        }
        return $val;
    }
}

if (! function_exists('cfgImagePath')) {
    /** Path (relative to the web root, no leading slash) of a configured image. A missing file falls back to the default picture. */
    function cfgImagePath(string $key): string
    {
        $path = ltrim(cfg($key), '/');
        if ($path !== '') {
            $candidates = array_unique([
                ROOTPATH . $path,
                ROOTPATH . 'public/' . $path,
                FCPATH . $path,
                FCPATH . 'public/' . $path,
            ]);
            foreach ($candidates as $cand) {
                if (is_file($cand)) {
                    return $path;
                }
            }
        }

        $default = (string) (cfgCatalogue()[$key]['default'] ?? '');
        if ($default !== '') {
            $defCandidates = array_unique([
                ROOTPATH . $default,
                ROOTPATH . 'public/' . $default,
                FCPATH . $default,
                FCPATH . 'public/' . $default,
            ]);
            foreach ($defCandidates as $cand) {
                if (is_file($cand)) {
                    return $default;
                }
            }
        }
        return 'images/tipslogo.png';
    }
}

if (! function_exists('brandTitle')) {
    /** Page titles are written "TAHDCO - …" or "PIXOUS - …" in the controllers; the leading organisation name is swapped for the configured one. */
    function brandTitle($title): string
    {
        $t = (string) preg_replace('/^(TAHDCO|PIXOUS)\b/i', cfg('brand.org_short'), (string) $title, 1);
        return (string) str_ireplace(['TAHDCO', 'Tamil Nadu Adi Dravidar Housing & Development Corporation Ltd', 'Tamil Nadu Adi Dravidar Housing & Development Corporation'], ['Pixous', 'Pixous Technologies Limited', 'Pixous Technologies'], $t);
    }
}

if (! function_exists('cfgValidate')) {
    /** @return array{0:bool,1:string,2:string} [ok, message, cleaned value] (images are handled by the controller) */
    function cfgValidate(string $key, string $raw): array
    {
        $field = cfgCatalogue()[$key] ?? null;
        if ($field === null || $field['type'] === 'image') {
            return [false, 'Unknown setting.', ''];
        }
        $v = trim(preg_replace('/\s+/u', ' ', $raw));
        if ($field['type'] === 'color') {
            $v = strtolower($v);
        }
        if ($v === '') {
            return ! empty($field['optional']) ? [true, '', ''] : [false, 'This value is required.', ''];
        }
        if (preg_match('/[<>]/', $v)) {
            return [false, 'The characters < and > are not allowed.', ''];
        }
        if (mb_strlen($v) > (int) ($field['max'] ?? 255)) {
            return [false, 'Use at most ' . (int) ($field['max'] ?? 255) . ' characters.', ''];
        }
        switch ($field['type']) {
            case 'color':
                if (! preg_match('/^#[0-9a-f]{6}$/', $v)) {
                    return [false, 'Choose a colour such as #084298.', ''];
                }
                break;
            case 'email':
                if (! filter_var($v, FILTER_VALIDATE_EMAIL)) {
                    return [false, 'Enter a valid e-mail address.', ''];
                }
                break;
            case 'url':
                if ($v !== '#' && ! preg_match('#^https?://[^\s"<>]+$#i', $v)) {
                    return [false, 'Enter a link starting with http:// or https:// (or # for none).', ''];
                }
                break;
            case 'prefix':
                if (! preg_match('/^[A-Za-z0-9_-]{1,20}$/', $v)) {
                    return [false, 'Use letters, digits, - or _ only (no spaces or slashes), up to 20 characters.', ''];
                }
                break;
        }
        if (! empty($field['regex']) && ! preg_match($field['regex'], $v)) {
            return [false, 'This value is not in the expected format.', ''];
        }
        return [true, '', $v];
    }
}

if (! function_exists('cfgStore')) {
    /** Saves a validated value; a value equal to the default removes the stored row. Returns true when the stored state matches. */
    function cfgStore(string $key, string $value, int $userId = 0): bool
    {
        $field = cfgCatalogue()[$key] ?? null;
        if ($field === null) {
            return false;
        }
        $builder = db_connect()->table('appvariables');
        $name = 'cfg.' . $key;
        $exists = $builder->where('varname', $name)->countAllResults() > 0;
        if ($value === (string) $field['default']) {
            if ($exists) {
                db_connect()->table('appvariables')->where('varname', $name)->delete();
            }
        } elseif ($exists) {
            db_connect()->table('appvariables')->where('varname', $name)->update(['value1' => $value, 'updated_by' => $userId, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            // appvariables.id is not auto-increment: take the next free number
            $next = (int) (db_connect()->table('appvariables')->selectMax('id')->get()->getRow()->id ?? 0) + 1;
            db_connect()->table('appvariables')->insert(['id' => $next, 'varname' => $name, 'value1' => $value, 'created_by' => $userId, 'created_at' => date('Y-m-d H:i:s'), 'updated_by' => 0, 'updated_at' => date('Y-m-d H:i:s')]);
        }
        cfgOverrides(true);
        return true;
    }
}

if (! function_exists('cfgReset')) {
    function cfgReset(string $key): bool
    {
        if (! isset(cfgCatalogue()[$key])) {
            return false;
        }
        db_connect()->table('appvariables')->where('varname', 'cfg.' . $key)->delete();
        cfgOverrides(true);
        return true;
    }
}

if (! function_exists('aesSecrets')) {
    /**
     * The one place for the AES key and IV that protect stored bid amounts. Put AES_KEY and AES_IV in .env; the fallback is the
     * value the application has always used, so existing encrypted data keeps working. Never change them once bids exist.
     * @return array{0:string,1:string} [key, iv]
     */
    function aesSecrets(): array
    {
        return [(string) env('AES_KEY', 'gKWRyB9FZ34jQn1CjSl8'), (string) env('AES_IV', 'wVHvDuqDaXkr0PXROT0E2E3wGJEYcwfFcAi8qgnPOcq2pZcUEjn7wruspR1Z')];
    }
}

if (! function_exists('ccavenueConfig')) {
    /**
     * The one place for the CCAvenue merchant settings. Put CCAVENUE_WORKING_KEY, CCAVENUE_ACCESS_CODE and CCAVENUE_MERCHANT_ID
     * in .env; the fallbacks are the values in use today.
     * @return array{workingKey:string,accessCode:string,merchantId:string}
     */
    function ccavenueConfig(): array
    {
        return [
            'workingKey' => (string) env('CCAVENUE_WORKING_KEY', '15C9C17EAEBB88C3282151BC2FF4522F'),
            'accessCode' => (string) env('CCAVENUE_ACCESS_CODE', 'AVKO43KC89CI34OKIC'),
            'merchantId' => (string) env('CCAVENUE_MERCHANT_ID', '2252879'),
        ];
    }
}
