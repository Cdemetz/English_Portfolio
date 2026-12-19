<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectsTest extends TestCase
{
    public function test_every_project_is_on_the_home_and_work_pages(): void
    {
        $home = $this->get('/');
        $work = $this->get('/work');

        foreach (config('projects.list') as $project) {
            $home->assertSee($project['title'])->assertSee("/work#project-{$project['id']}", false);
            $work->assertSee($project['title'])->assertSee("id=\"project-details-{$project['id']}\"", false);
        }
    }

    public function test_project_ids_are_unique(): void
    {
        $ids = array_column(config('projects.list'), 'id');

        $this->assertSame($ids, array_unique($ids));
    }

    // A typo in a technology would silently remove the project from the filter
    public function test_every_technology_belongs_to_a_category(): void
    {
        $known = array_merge(...array_values(config('projects.categories')));

        foreach (config('projects.list') as $project) {
            $this->assertSame([], array_values(array_diff($project['technologies'], $known)), $project['title']);
        }
    }
}
