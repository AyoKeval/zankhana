<?php

namespace App\Services;

class PlagiarismService
{
    /**
     * External plagiarism checker tools recommended for editorial screening.
     *
     * @return array<int, array<string, string>>
     */
    public static function tools(): array
    {
        return [
            [
                'key' => 'quetext',
                'name' => 'Quetext',
                'url' => 'https://www.quetext.com/plagiarism-checker',
                'badge' => 'DeepSearch',
                'description' => 'Contextual similarity checker with citation assistant and highlighted source snippets.',
            ],
            [
                'key' => 'duplichecker',
                'name' => 'DupliChecker',
                'url' => 'https://www.duplichecker.com/',
                'badge' => 'Web & File',
                'description' => 'Quick online plagiarism scanner supporting pasted text and uploaded document files.',
            ],
            [
                'key' => 'smallseotools',
                'name' => 'SmallSEOTools',
                'url' => 'https://smallseotools.com/plagiarism-checker/',
                'badge' => 'Sentence Check',
                'description' => 'Checks sentence-by-sentence matches across web pages and generates matched URL lists.',
            ],
            [
                'key' => 'plagiarismdetector',
                'name' => 'PlagiarismDetector',
                'url' => 'https://plagiarismdetector.net/',
                'badge' => 'Quick Scan',
                'description' => 'Online duplicate content scanner highlighting unique vs. plagiarized percentages.',
            ],
        ];
    }

    /**
     * Allowed screening statuses and their UI display metadata.
     *
     * @return array<string, array<string, string>>
     */
    public static function statuses(): array
    {
        return [
            'pending' => [
                'label' => 'Waiting to Check',
                'short' => 'Pending',
                'variant' => 'warning',
            ],
            'cleared' => [
                'label' => 'Verified / Original',
                'short' => 'Verified',
                'variant' => 'success',
            ],
            'flagged' => [
                'label' => 'Copied / Needs Revision',
                'short' => 'Flagged',
                'variant' => 'danger',
            ],
        ];
    }
}
