<?php
  /**
   * Constants for use in WP All Import product feed XML import templates for Oxford University Press South Africa
   *
   * @author  Elizabeth Meyer <elizabeth@hereandnowdigital.co.za>
   * @package OUPSA-product-feed
   *
   **/

  if ( ! defined( 'ABSPATH' ) )
        exit; // Exit if accessed directly.

  if ( ! defined( 'OUPSA_CATS_DIVIDER' ) )
    define( 'OUPSA_CATS_DIVIDER', '>');

  if ( ! defined( 'OUPSA_CATS_HIERARCHY_DIVIDER' ) )
    define( 'OUPSA_CATS_HIERARCHY_DIVIDER', '>');

  if ( ! defined( 'OUPSA_CATS_GROUPS_DIVIDER' ) )
    define( 'OUPSA_CATS_GROUPS_DIVIDER', '|');

  if ( ! defined( 'OUPSA_MPG_EBOOK' ) )
    define( 'OUPSA_MPG_EBOOK', 'EP');

  if ( ! defined( 'OUPSA_MAIN_CATS' ) )
     define( 'OUPSA_MAIN_CATS', [
       'SCHOOL' => 'School',
       'HE' => 'Higher Education',
       'TVET' => 'TVET',
       'DICT' => 'Dictionaries and Thesauruses',
       'RESOURCES' => 'Resources and Home Learning'
     ] );


  if ( ! defined( 'OUPSA_CODES_LANGUAGES' ) )
    define( 'OUPSA_CODES_LANGUAGES', [
        'AF'  => 'Afrikaans',
        'AF1' => 'Afrikaans First Additional',
        'AF2' => 'Afrikaans Second Additional',
        'AR'  => 'Arabic',
        'CH'  => 'Chitonga',
        'CI'  => 'Cibemba',
        'CN'  => 'Cinyanja',
        'CY'  => 'Welsh',
        'DE'  => 'German',
        'EL'  => 'Greek',
        'EN'  => 'English',
        'EN1' => 'English First Additional Language',
        'EN2' => 'English Second Additional',
        'ES'  => 'Spanish',
        'FR'  => 'French',
        'GA'  => 'Irish',
        'HE'  => 'Hebrew',
        'HI'  => 'Hindi',
        'IT'  => 'Italian',
        'JA'  => 'Japanese',
        'LA'  => 'Latin',
        'LM'  => 'Latin American',
        'ND'  => 'IsiNdebele',
        'NR'  => 'South Ndebele',
        'NS'  => 'Sepedi',
        'NY'  => 'Chichewa',
        'PT'  => 'Portuguese',
        'RU'  => 'Russian',
        'SH'  => 'Shona',
        'SQ'  => 'Albanian',
        'SS'  => 'SiSwati',
        'ST'  => 'Sesotho',
        'SW'  => 'Swahili',
        'TN'  => 'Setswana',
        'TS'  => 'Xitsonga',
        'TU'  => 'Turkish',
        'VE'  => 'Tshivenda',
        'XH'  => 'IsiXhosa',
        'XH1' => 'IsiXhosa First Additional',
        'ZH'  => 'Chinese',
        'ZU'  => 'IsiZulu',
        'ZU1' => 'IsiZulu First Additional',
        'NS1' => 'Sepedi FAL',
        'ST1' => 'Sesotho FAL',
        'EAF' => 'ENGLISH-AFRIKAANS',
        'END' => 'ENGLISH-ISINDEBELE',
        'EXH' => 'ENGLISH-ISIXHOSA',
        'EZU' => 'ENGLISH-ISIZULU',
        'ENS' => 'ENGLISH-SEPEDI',
        'EST' => 'ENGLISH-SESOTHO',
        'ETN' => 'ENGLISH-SETSWANA',
        'ESS' => 'ENGLISH-SISWATI',
        'EVE' => 'ENGLISH-TSHIVENDA',
        'ETS' => 'ENGLISH-XITSONGA',
        'MUL' => 'MULTILINGUAL',
        'CEL' => 'CLASSICAL GREEK',
        'PO'  => 'POLISH',
        'UR'  => 'URDU'
      ]);

  if (!defined('OUPSA_CODES_DIVISIONS'))
    define('OUPSA_CODES_DIVISIONS', [
      '11' => 'Higher Education Local',
      '12' => 'Higher Education Import',
      '13' => 'Higher Education Agency',
      '21' => 'Schools Local',
      '22' => 'Schools Import',
      '23' => 'Schools Agency',
      '31' => 'Dictionaries & Trade Local',
      '32' => 'Dictionaries & Trade Import',
      '33' => 'Dictionaries & Trade Agency',
      '41' => 'ORBIS Local',
      '42' => 'ORBIS Import',
      '43' => 'ORBIS Agency',
      '51' => 'TVET & Tech & Vocational E&T',
      '61' => 'PD Local',
      '62' => 'PD Import',
      '63' => 'PD Agency',
      '99' => 'Reference'
    ]);

   if (!defined('OUPSA_CODES_SALES_STATUS'))
    define('OUPSA_CODES_SALES_STATUS', [
      'AB' => 'Pub abandoned',
      'IP' => 'in Print',
      'MF' => 'Make on demand',
      'NP' => 'New publication',
      'NR' => 'No market rights',
      'OF' => 'Other format available',
      'OI' => 'Out of Stock indefinitely',
      'OP' => 'Out of print',
      'OR' => 'Replace new edition',
      'RF' => 'Refer to supplier',
      'TO' => 'Import to order',
      'TU' => 'Temporary unavailable'
    ]);

  if (!defined('OUPSA_CAT_MAP_SCHOOL')) {
    define('OUPSA_CAT_MAP_SCHOOL', [
      'ACC' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'AGS' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'BUS' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'COR' => [
        'AA1' => ['AF', 'EN'],
        'AA2' => ['AF', 'EN'],
        'AA3' => ['AF', 'EN'],
        'AA4' => ['AF', 'EN'],
        'AA5' => ['AF', 'EN'],
        'AA6' => ['AF', 'EN'],
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
      ],
      'COS' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'ARC' => [
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
      ],
      'ECO' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['EN'],
      ],
      'EMS' => [
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
      ],
      'GEO' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'HIS' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'LAC' => [
        'AA0' => ['TN'],
        'AA1' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'ND', 'SS', 'TS'],
        'AA2' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'ND', 'SS', 'TS'],
        'AA3' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'ND', 'SS', 'TS'],
        'A10' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'ND', 'SS', 'TS'],
        'AA4' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
        'AA5' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
        'AA6' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
        'A11' => ['EN', 'EN1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
        'AA7' => ['EN', 'EN1', 'NS', 'TN'],
        'AA8' => ['EN', 'EN1', 'NS', 'TN'],
        'AA9' => ['EN', 'EN1', 'NS', 'TN'],
        'A12' => ['EN', 'EN1', 'NS', 'TN'],
        'AB1' => ['EN', 'EN1', 'AF1', 'XH', 'ZU', 'NS', 'ST'],
        'AB2' => ['EN', 'EN1', 'AF1', 'XH', 'ZU', 'NS', 'ST'],
        'AB3' => ['EN', 'EN1', 'AF1', 'XH', 'ZU', 'NS', 'ST'],
        'AB' => ['EN', 'EN1', 'AF1', 'XH', 'ZU', 'NS', 'ST'],
      ],
      'LIO' => [
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'LIS' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['EN'],
      ],
      'LI1' => [
        'AA1' => ['EN', 'AF', 'XH', 'ZU', 'NS', 'ST', 'TN', 'SS', 'VE', 'ND', 'TS'],
        'AA2' => ['EN', 'AF', 'XH', 'ZU', 'NS', 'ST', 'TN', 'SS', 'VE', 'ND', 'TS'],
        'AA3' => ['EN', 'AF', 'XH', 'ZU', 'NS', 'ST', 'TN', 'SS', 'VE', 'ND', 'TS'],
        'AA4' => ['AF', 'EN'],
        'AA5' => ['AF', 'EN'],
        'AA6' => ['AF', 'EN'],
      ],
      'LAL' => [
        'A12' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'ZU', 'NS', 'ST', 'TN', 'SS', 'VE'],
        'AB' => ['EN', 'EN1', 'XH', 'ZU', 'NS', 'ST', 'TN', 'SS', 'VE'],
      ],
      'LAR' => [
        'AA1' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'SS', 'TS', 'VE'],
        'AA2' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'SS', 'TS', 'VE'],
        'AA3' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'SS', 'TS', 'VE'],
        'A10' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'ZU1', 'NS', 'NS1', 'ST', 'ST1', 'TN', 'SS', 'TS', 'VE'],
        'AA4' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
        'AA5' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
        'AA6' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
        'A11' => ['EN', 'EN1', 'AF', 'AF1', 'XH', 'XH1', 'ZU', 'NS', 'ST', 'TN'],
      ],
      'MAT' => [
        'AA1' => ['EN', 'AF', 'XH', 'NS', 'TN', 'ND', 'TS', 'VE', 'SS'],
        'AA2' => ['EN', 'AF', 'XH', 'NS', 'TN', 'ND', 'TS', 'VE', 'SS'],
        'AA3' => ['EN', 'AF', 'XH', 'NS', 'TN', 'ND', 'TS', 'VE', 'SS'],
        'AA4' => ['AF', 'EN'],
        'AA5' => ['AF', 'EN'],
        'AA6' => ['AF', 'EN'],
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
      ],
      'MAL' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
      'NAS' => [
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
      ],
      'NST' => [
        'AA4' => ['AF', 'EN'],
        'AA5' => ['AF', 'EN'],
        'AA6' => ['AF', 'EN'],
      ],
      'PHS' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['EN'],
      ],
      'SOS' => [
        'AA4' => ['AF', 'EN'],
        'AA5' => ['AF', 'EN'],
        'AA6' => ['AF', 'EN'],
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
      ],
      'TEC' => [
        'AA7' => ['AF', 'EN'],
        'AA8' => ['AF', 'EN'],
        'AA9' => ['AF', 'EN'],
      ],
      'TOU' => [
        'AB1' => ['AF', 'EN'],
        'AB2' => ['AF', 'EN'],
        'AB3' => ['AF', 'EN'],
      ],
    ]);
  }


  if (!defined('OUPSA_SCHOOL_SUBJECTS'))
     define('OUPSA_SCHOOL_SUBJECTS', [
       'ACC' => 'Accounting',
       'AGS' => 'Agricultural Sciences',
       'BUS' => 'Business Studies',
       'COR' => 'Coding & Robotics',
       'COS' => 'Consumer Studies',
       'ARC' => 'Creative Arts',
       'ECO' => 'Economics',
       'EMS' => 'Economics & Management Sciences',
       'GEO' => 'Geography',
       'HIS' => 'History',
       'LAC' => 'Languages',
       'LIO' => 'Life Orientation',
       'LIS' => 'Life Sciences',
       'LI1' => 'Life Skills',
       'LAL' => 'Literature',
       'MAT' => 'Mathematics',
       'MAL' => 'Mathematical Literacy',
       'NAS' => 'Natural Sciences',
       'NST' => 'Natural Sciences & Technology',
       'LAR' => 'Phonics Programmes & Reading Schemes',
       'PHS' => 'Physical Sciences',
       'SOS' => 'Social Sciences',
       'TEC' => 'Technology',
       'TOU' => 'Tourism'
     ] );

  if (!defined('OUPSA_CODES_MATERIAL_GROUP_1'))
    define('OUPSA_CODES_MATERIAL_GROUP_1', [
      "AA1" => "Grade 1",
      "AA2" => "Grade 2",
      "AA3" => "Grade 3",
      "AA4" => "Grade 4",
      "AA5" => "Grade 5",
      "AA6" => "Grade 6",
      "AA7" => "Grade 7",
      "AA8" => "Grade 8",
      "AA9" => "Grade 9",
      "AB1" => "Grade 10",
      "AB2" => "Grade 11",
      "AB3" => "Grade 12",
      "A10" => ["Grade 1", "Grade 2", "Grade 3"],
      "A12" => ["Grade 4", "Grade 5", "Grade 6"],
      "AB" => ["Grade 10", "Grade 11", "Grade 12"],
      "AC1" => "N1",
      "AC2" => "N2",
      "AC3" => "N3",
      "AC4" => "N4",
      "AC5" => "N5",
      "AC6" => "N6",
      "AC8" => "Level 2",
      "AC9" => "Level 3",
      "AC10" => "Level 4"
  ]);

  if (!defined('OUPSA_CODES_MATERIAL_GROUP_2'))
    define('OUPSA_CODES_MATERIAL_GROUP_2',  [
      'AS'  => 'Atlases',
      'BB'  => 'Big Books',
      'CBK' => 'Course Books',
      'DIC' => 'Dictionary',
      'IM'  => 'Instructor Manuals',
      'INT' => 'Interactive Content',
      'ISE' => 'International Student Edition',
      'KAM' => 'Kamusi',
      'LFB' => 'Language Reference Books',
      'LIB' => 'Library Reference Books',
      'PT'  => 'Posters & Friezes',
      'RBK' => 'Resource Book',
      'RD'  => 'Reader',
      'RES' => 'Resources',
      'REV' => 'Revision',
      'SB'  => 'Student Book',
      'SG'  => 'Study guides',
      'TB'  => 'Test Bank',
      'TG'  => 'Teacher Guide',
      'WBK' => 'Workbooks',
      'WS'  => 'Worksheets',
    ]);

  if (!defined('OUPSA_CODES_MG2_RESEARCH_AND_HOME_LEARNING'))
    define('OUPSA_CODES_MG2_RESEARCH_AND_HOME_LEARNING', [
      'AS', 'BB', 'CBK', 'RES', 'IM', 'INT', 'ISE', 'LFB',
      'LIB', 'PT', 'RBK', 'RD', 'RES', 'REV', 'SB', 'SG',
      'TB', 'TG', 'WBK', 'WS'
    ]);


  if (!defined('OUPSA_CODES_MG3_HE'))
    define('OUPSA_CODES_MG3_HE', [
    'BUM' => 'Business Management',
    'ACC' => 'Accounting & Auditing',
    'ECO' => 'Economics',
    'SOS' => 'Social Sciences',
    'LAW' => 'Law',
    'HUM' => 'Humanities',
    'MED' => 'Health Sciences',
    'NUR' => 'Health Sciences',
    'PSY' => 'Health Sciences',
    'ESM' => 'Teacher Education',
    ]);

  if (!defined('OUPSA_CODES_MATERIAL_GROUP_3'))
    define('OUPSA_CODES_MATERIAL_GROUP_3', [
      'ACC' => 'Accounting',
      'AGS' => 'Agricultural Sciences',
      'ARC' => 'Arts & Culture',
      'ATL' => 'Atlas',
      'BAS' => 'Batchelor of Science',
      'BUM' => 'Business & Management',
      'BUS' => 'Business Studies',
      'COM' => 'Communication',
      'COS' => 'Consumer Studies',
      'DIC' => 'Dictionary',
      'ECD' => 'Early Childhood Development',
      'ECO' => 'Economics',
      'ELA' => 'ELT EAP',
      'ELB' => 'ELT Business',
      'ELC' => 'ELT Adult Course Books',
      'ELD' => 'ELT Dictionaries',
      'ELE' => 'ELT Exams/Tests',
      'ELG' => 'ELT Grammar',
      'ELK' => 'ELT Skills',
      'ELO' => 'ELT Other',
      'ELP' => 'ELT Other Course Books',
      'ELR' => 'ELT Readers',
      'ELS' => 'ELT Career Specific Series',
      'ELT' => 'ELT Teacher\'s Reference',
      'EMS' => 'Economics & Management Sciences',
      'ENG' => 'Engineering',
      'ENS' => 'Environmental Sciences',
      'ESM' => 'Education Studies and Management',
      'FIC' => 'Fiction',
      'GE1' => 'Geology',
      'GEO' => 'Geography',
      'HAN' => 'Handwriting',
      'HIS' => 'History',
      'HUM' => 'Humanities',
      'IMP' => 'Imports',
      'INT' => 'Information Technology',
      'LAC' => 'Languages',
      'LAL' => 'Literature',
      'LAR' => 'Reading Schemes',
      'LI1' => 'Life Skills',
      'LIL' => 'Language & Literacies',
      'LIO' => 'Life Orientation',
      'LIS' => 'Life Sciences',
      'LAW' => 'Law',
      'LRC' => 'Languages - Core Readers',
      'LRF' => 'Languages - Fiction Readers',
      'LRN' => 'Languages - Non-Fiction Readers',
      'LRP' => 'Languages - Phonic Readers',
      'MAL' => 'Mathematical Literacy',
      'MAR' => 'Marketing',
      'MAT' => 'Mathematics',
      'MDA' => 'Media',
      'MMT' => 'Marketing Management',
      'NAS' => 'Natural Sciences',
      'NOF' => 'Non-Fiction',
      'NUM' => 'Mathematics',
      'NUR' => 'Nursing',
      'PHI' => 'Philosophy',
      'PHS' => 'Physical Sciences',
      'PLW' => 'Private Law',
      'POL' => 'Politics',
      'POS' => 'Political Sciences',
      'PRL' => 'Procedural Law',
      'PSY' => 'Psychology',
      'PUB' => 'Public Administration',
      'PUL' => 'Public Law',
      'REL' => 'Religion',
      'RES' => 'Research Methodology',
      'SCW' => 'Social Work',
      'SMT' => 'Sales Management',
      'SOC' => 'Sociology',
      'SOS' => 'Social Sciences',
      'TAX' => 'Taxation',
      'TEC' => 'Technology',
      'TES' => 'Technical Skills',
      'TOU' => 'Tourism'
    ]);


  if (!defined('OUPSA_CAT_TVET_LEVELS') )
    define('OUPSA_CAT_TVET_LEVELS', [
      'NATED Business' => [
        'ADM' => 'Administration',
        'COM' => 'Communication',
        'CSS' => 'Computer Sciences',
        'EDU' => 'Educare',
        'EBM' => 'Entrepreneurship & Business Management',
        'ECO' => 'Economics',
        'FIN' => 'Finance',
        'HRS' => 'Human Resources',
        'MMT' => 'Marketing & Sales',
        'SMT' => 'Marketing & Sales',
        'PUB' => 'Public Administration',
        'MAT' => 'Mathematics'
      ],
      'NATED Engineering' => [
        'EGM' => 'Engineering Mathematics',
        'EGS' => 'Engineering Science',
        'EEN' => 'Electrical Engineering'
      ],
      'NCV' => [
        'COR' => 'Coding & Robotics'
      ]
    ]);

  if (!defined('OUPSA_CATS_DICT_THES') )
  define('OUPSA_CATS_DICT_THES', [
    'DICT MONO PRE_SCHL' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Pre-Primary'],
    'DICT MONO PRI_SCHL' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Primary School'],
    'DICT MONO SEC_SCHL' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Secondary School'],
    'DICT MONO FET' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Secondary School'],
    'DICT MONO ADULT' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT MONO POST_GRD' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT MONO PROF' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT MONO UNDERGRD' => ['LEVEL_2' => 'Monolingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT BIMU PRE_SCHL' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Pre-Primary'],
    'DICT BIMU PRI_SCHL' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Primary School'],
    'DICT BIMU SEC_SCHL' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Secondary School'],
    'DICT BIMU FET' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Secondary School'],
    'DICT BIMU ADULT' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT BIMU POST_GRD' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT BIMU PROF' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT BIMU UNDERGRD' => ['LEVEL_2' => 'Bi/Multilingual Dictionaries', 'LEVEL_3' => 'Student / Adult'],
    'DICT COMB PRE_SCHL' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Pre-Primary'],
    'DICT COMB PRI_SCHL' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Primary School'],
    'DICT COMB SEC_SCHL' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Secondary School'],
    'DICT COMB FET' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Secondary School'],
    'DICT COMB ADULT' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
    'DICT COMB POST_GRD' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
    'DICT COMB PROF' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
    'DICT COMB UNDERGRD' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
    'DICT THES PRE_SCHL' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Pre-Primary'],
    'DICT THES PRI_SCHL' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Primary School'],
    'DICT THES SEC_SCHL' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Secondary School'],
    'DICT THES FET' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Secondary School'],
    'DICT THES ADULT' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
    'DICT THES POST_GRD' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
    'DICT THES PROF' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
    'DICT THES UNDERGRD' => ['LEVEL_2' => 'Dictionary + Thesaurus Combination', 'LEVEL_3' => 'Student / Adult'],
  ]);

if (!defined('OUPSA_CODES_DCHAIN_SPEC_STATUS'))
  define( 'OUPSA_CODES_DCHAIN_SPEC_STATUS', [
    "AB" => "Pub abandoned",
    "IP" => "In Print",
    "MF" => "Make on demand",
    "NP" => "New publication",
    "NR" => "No market rights",
    "OF" => "Other format available",
    "OI" => "Out of Stock indefinitely",
    "OP" => "Out of print",
    "OR" => "Replace new edition",
    "RF" => "Refer to supplier",
    "TO" => "Import to order",
    "TU" => "Temporary unavailable"
  ] );

  if (!defined('OUPSA_CODES_PUBLICATION_TYPE'))
    define( 'OUPSA_CODES_PUBLICATION_TYPE', [
      '01' => 'Monography',
      '02' => 'Magazine',
      '03' => 'Newspaper',
      '04' => 'Loose-leaf',
      '05' => 'Newsletter',
      '06' => 'Database',
      'AA' => 'Audio Recording',
      'AB' => 'Audio Cassette',
      'AC' => 'Audio CD',
      'AE' => 'Aud Disc-not CD',
      'BB' => 'Hardback',
      'BC' => 'Paperback',
      'BD' => 'Loose Leaf',
      'BE' => 'Spiral Bound',
      'FA' => 'Film/Transpcy',
      'BG' => 'Leather Binding',
      'BZ' => 'Other Bk Format',
      'CA' => 'Sheet map',
      'CB' => 'Sheet map, fold',
      'CC' => 'Sheet mat, flat',
      'CD' => 'Sheet map, roll',
      'DB' => 'CD Rom',
      'DD' => 'DVD',
      'DF' => 'Diskette',
      'DG' => 'Ebook',
      'DH' => 'On-Line File',
      'DM' => 'USB Flash Drive',
      'PD' => 'PD Course',
      'PE' => 'Copymasters',
      'PH' => 'Kit',
      'PI' => 'Sheet Music',
      'PK' => 'Poster',
      'PO' => 'Wallchart',
      'VA' => 'Video',
      'VC' => 'Video VHS NTSC',
      'WW' => 'Mixed Media',
      'WX' => 'Quantity Pack',
      'XC' => 'Dumpbin Filled',
      'XD' => 'Counterpck Empty',
      'XE' => 'Counterpck Full'
    ] );


