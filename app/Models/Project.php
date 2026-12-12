<?php

namespace Boilerplate\Models;

use Boilerplate\Taxonomies\Skill;

class Project extends PostModel
{
    public function getTagline(): string
    {
        return get_field('tagline', $this->post->ID) ?: '';
    }

    public function getSkills()
    {
        return $this->getTerms(Skill::$slug);
    }

    public function getRole(): string
    {
        return (string) get_field('role', $this->post->ID);
    }

    public function getAgency(): string
    {
        return (string) get_field('agency', $this->post->ID);
    }

    public function getUrl(): string
    {
        return (string) get_field('url', $this->post->ID);
    }
}
