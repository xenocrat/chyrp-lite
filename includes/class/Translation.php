<?php
   /**
    * Class: Translation
    * A shim for translation support in the absence of GNU gettext.
    */
    class Translation {
        const MO_MAGIC_WORD_BE = 0x950412de;
        const MO_MAGIC_WORD_LE = 0xde120495;
        const MO_SIZEOF_HEADER = 28;

        # Array: $mo
        # The loaded translations for each domain.
        private $mo = array();

        # String: $locale
        # The current locale.
        private $locale = "en_US";

        /**
         * Function: __construct
         * Discovers the current locale.
         */
        private function __construct() {
            $this->locale = get_locale();
        }

       /**
        * Function: load
        * Loads translations from the .mo file into the supplied domain.
        *
        * Parameters:
        *     $domain - The name of this translation domain.
        *     $path - The path to the locale directory.
        *     $reload - Reload the translation if already loaded?
        */
        public function load(
            $domain,
            $path,
            $reload = false
        ): bool {
            $filepath =
                $path.DIR.$this->locale.DIR.
                "LC_MESSAGES".DIR.$domain.".mo";

            if (isset($this->mo[$domain]) and !$reload)
                return true;

            if (!is_file($filepath) or !is_readable($filepath))
                return false;

            $mo_file = file_get_contents($filepath);
            $mo_data = array();
            $mo_length = strlen($mo_file);

            if (self::MO_SIZEOF_HEADER > $mo_length)
                return false;

            $magic_word = unpack("Nmagic", $mo_file)["magic"];

            switch ($magic_word) {
                case self::MO_MAGIC_WORD_BE:
                    $big_endian = true;
                    break;

                case self::MO_MAGIC_WORD_LE:
                    $big_endian = false;
                    break;

                default:
                    return false;
            }

            $unpack = ($big_endian) ?
                "Nformat/Nnum/Nor/Ntr" :
                "Vformat/Vnum/Vor/Vtr" ;

            $mo_offset = unpack($unpack, $mo_file, 4);

            $unpack = ($big_endian) ?
                "Nlength/Noffset" :
                "Vlength/Voffset" ;

            for ($i = 0; $i < $mo_offset["num"]; $i++) {
                $or_str_offset = $mo_offset["or"] + ($i * 8);
                $tr_str_offset = $mo_offset["tr"] + ($i * 8);

                if (($or_str_offset + 8) > $mo_length)
                    return false;

                if (($tr_str_offset + 8) > $mo_length)
                    return false;

                $or_str_meta = unpack($unpack, $mo_file, $or_str_offset);
                $tr_str_meta = unpack($unpack, $mo_file, $tr_str_offset);

                $or_str_end = $or_str_meta["offset"] + $or_str_meta["length"];
                $tr_str_end = $tr_str_meta["offset"] + $tr_str_meta["length"];

                if ($or_str_end > $mo_length)
                    return false;

                if ($tr_str_end > $mo_length)
                    return false;

                $or_str_data = substr(
                    $mo_file,
                    $or_str_meta["offset"],
                    $or_str_meta["length"]
                );

                $tr_str_data = substr(
                    $mo_file,
                    $tr_str_meta["offset"],
                    $tr_str_meta["length"]
                );

                # Discover null-separated plural forms.
                $or_str_data = explode("\0", $or_str_data);
                $tr_str_data = explode("\0", $tr_str_data);

                # Add discovered messages to the data.
                $mo_data[] = array(
                    "or" => $or_str_data,
                    "tr" => $tr_str_data
                );
            }

            $this->mo[$domain] = $mo_data;
            return true;
        }

       /**
        * Function: text
        * Returns the singular or plural translation of a string.
        *
        * Parameters:
        *     $domain - The translation domain to search.
        *     $single - Singular string.
        *     $plural - Pluralized string (optional).
        *     $number - The number to judge by (optional).
        */
        public function text(
            $domain,
            $single,
            $plural = null,
            $number = 1
        ): string {
            if (isset($plural)) {
                $array = $this->find($domain, $plural);
                $n = (int) $number;
                $nplural = $this->nplural($n);
                return fallback(
                    $array[$nplural],
                    ($n != 1) ? $plural : $single
                );
            }

            $array = $this->find($domain, $single);
            return fallback($array[0], $single);
        }

       /**
        * Function: find
        * Returns a translation array from the supplied domain.
        */
        public function find(
            $domain,
            $string
        ): array {
            if (!isset($this->mo[$domain]))
                return array();

            foreach ($this->mo[$domain] as $entry) {
                if (in_array($string, $entry["or"], true))
                    return $entry["tr"];
            }

            return array();
        }

       /**
        * Function: nplural
        * Support for for languages with n != 2 plural forms.
        */
        private function nplural(
            $n
        ): int {
            static $base;

            if (!isset($base))
                $base = strtolower(lang_base($this->locale));

            switch ($base) {
                case "ar":
                    if ($n == 0)
                        return 0;
                    elseif ($n == 1)
                        return 1;
                    elseif ($n == 2)
                        return 2;
                    elseif ($n % 100 >= 3 && $n % 100 <= 10)
                        return 3;
                    elseif ($n % 100 >= 11 && $n % 100 <= 99)
                        return 4;
                    else
                        return 5;

                case "be":
                case "hr":
                case "sr":
                case "ru":
                case "uk":
                    if ($n %10 == 1 && $n % 100 != 11)
                        return 0;
                    elseif ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 10 || $n % 100 >= 20))
                        return 1;
                    else
                        return 2;

                case "cs":
                case "sk":
                    if ($n == 1)
                        return 0;
                    elseif ($n >= 2 && $n <= 4)
                        return 1;
                    else
                        return 2;

                case "fr":
                    return ($n > 1) ? 1 : 0 ;

                case "gd":
                    if ($n == 1)
                        return 0;
                    elseif ($n == 2)
                        return 1;
                    else
                        return 2;

                case "ja":
                case "ko":
                case "th":
                case "vi":
                case "zh":
                    return 0;

                case "lt":
                    if ($n % 10 == 1 && $n % 100 != 11)
                        return 0;
                    elseif ($n % 10 >= 2 && ($n % 100 < 10 || $n % 100 >= 20))
                        return 1;
                    else
                        return 2;

                case "lv":
                    if ($n % 10 == 1 && $n % 100 != 11)
                        return 0;
                    elseif ($n != 0)
                        return 1;
                    else
                        return 2;

                case "pl":
                    if ($n == 1)
                        return 0;
                    elseif ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14))
                        return 1;
                    else
                        return 2;

                case "ro":
                    if ($n == 1)
                        return 0;
                    elseif ($n == 0 || ($n % 100 > 0 && $n % 100 < 20))
                        return 1;
                    else
                        return 2;

                case "sl":
                    if ($n % 100 == 1)
                        return 0;
                    elseif ($n % 100 == 2)
                        return 1;
                    elseif ($n % 100 == 3 || $n % 100 == 4)
                        return 2;
                    else
                        return 3;

                default:
                    return ($n != 1) ? 1 : 0 ;
            }
        }

        /**
         * Function: current
         * Returns a singleton reference to the current class.
         */
        public static function & current(
        ): self {
            static $instance = null;

            if (empty($instance))
                $instance = new self();

            return $instance;
        }
    }
