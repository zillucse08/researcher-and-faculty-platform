<?php

namespace App\Support;

use App\Models\NewsPost;
use App\Models\Person;
use App\Models\Publication;

/**
 * Builds schema.org JSON-LD payloads from real model data only. Fields
 * without real values are omitted rather than filled with placeholders.
 */
class StructuredData
{
    public static function person(Person $person): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $person->display_name,
            'url' => route('home'),
        ];

        if ($person->professional_title) {
            $schema['jobTitle'] = $person->professional_title;
        }

        if ($person->short_bio) {
            $schema['description'] = $person->short_bio;
        }

        if ($person->profilePhoto) {
            $schema['image'] = $person->profilePhoto->url;
        }

        if ($person->email) {
            $schema['email'] = $person->email;
        }

        $primaryAffiliation = $person->academicAffiliations()->where('is_primary', true)->first();

        if ($primaryAffiliation) {
            $schema['worksFor'] = [
                '@type' => 'Organization',
                'name' => $primaryAffiliation->organization,
            ];
        }

        $sameAs = $person->externalProfiles()->visible()->ordered()->pluck('url')->all();

        if (! empty($sameAs)) {
            $schema['sameAs'] = $sameAs;
        }

        return $schema;
    }

    public static function scholarlyArticle(Publication $publication): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ScholarlyArticle',
            'headline' => $publication->title,
            'url' => route('publications.show', $publication),
        ];

        if ($publication->abstract) {
            $schema['description'] = $publication->abstract;
        }

        if ($publication->publication_date) {
            $schema['datePublished'] = $publication->publication_date->toDateString();
        } elseif ($publication->publication_year) {
            $schema['datePublished'] = (string) $publication->publication_year;
        }

        if ($publication->journal_name) {
            $schema['isPartOf'] = [
                '@type' => 'Periodical',
                'name' => $publication->journal_name,
            ];
        }

        if ($publication->doi) {
            $schema['sameAs'] = 'https://doi.org/'.$publication->doi;
        }

        $authorNames = $publication->authors->pluck('display_name')->all();

        if (! empty($authorNames)) {
            $schema['author'] = array_map(
                fn (string $name) => ['@type' => 'Person', 'name' => $name],
                $authorNames
            );
        }

        return $schema;
    }

    public static function newsArticle(NewsPost $post): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $post->title,
            'url' => route('news.show', $post),
        ];

        if ($post->excerpt) {
            $schema['description'] = $post->excerpt;
        }

        if ($post->published_at) {
            $schema['datePublished'] = $post->published_at->toIso8601String();
        }

        if ($post->featuredImage) {
            $schema['image'] = $post->featuredImage->url;
        }

        if ($post->person) {
            $schema['author'] = [
                '@type' => 'Person',
                'name' => $post->person->display_name,
            ];
        }

        return $schema;
    }
}
