<?php

namespace App;

final class ShowcaseSnippets
{
    public static function all(): array
    {
        return [
            "buttons" => <<<'TWIG'
<twig:e9li:Button variant="solid" color="primary">Primary</twig:e9li:Button>
<twig:e9li:Button variant="outline">Outline</twig:e9li:Button>
<twig:e9li:Button variant="ghost">Ghost</twig:e9li:Button>
<twig:e9li:Button variant="soft" color="success">Soft</twig:e9li:Button>
TWIG,
            "badges" => <<<'TWIG'
<twig:e9li:Badge color="primary">Primary</twig:e9li:Badge>
<twig:e9li:Badge variant="solid" color="success">Solid</twig:e9li:Badge>
<twig:e9li:Badge variant="outline" color="info" size="xs">Extra small</twig:e9li:Badge>
TWIG,
            "avatars" => <<<'TWIG'
<twig:e9li:Avatar name="Jane Cooper" />
<twig:e9li:Avatar name="Ada Lovelace" color="info" />
TWIG,
            "cards" => <<<'TWIG'
<twig:e9li:Card variant="outline">
    <twig:e9li:Card:Header>
        <twig:e9li:Card:Heading>Outline</twig:e9li:Card:Heading>
    </twig:e9li:Card:Header>
    <twig:e9li:Card:Body>Body copy.</twig:e9li:Card:Body>
</twig:e9li:Card>
TWIG,
            "kanban" => <<<'TWIG'
<twig:e9li:Kanban :columns="columns" />
TWIG,
            "tooltips" => <<<'TWIG'
<twig:e9li:Tooltip text="Share this page">
    <twig:e9li:Button size="sm">Share</twig:e9li:Button>
</twig:e9li:Tooltip>
TWIG,
            "alerts" => <<<'TWIG'
<twig:e9li:Alert color="info" title="Heads up" closeable>
    You can dismiss this alert.
</twig:e9li:Alert>
TWIG,
            "loading" => <<<'TWIG'
<twig:e9li:Loading label="Fetching records" />
TWIG,
            "progress" => <<<'TWIG'
<twig:e9li:Progress :value="64" label="Uploading" />
TWIG,
            "inputs" => <<<'TWIG'
<twig:e9li:Input id="name" name="name" label="Name" placeholder="Jane" />
<twig:e9li:Input id="locked" name="locked" label="Read only" value="Cannot edit" readonly />
<twig:e9li:TagInput id="tags" name="tags" label="Tags" value="design,urgent" />
TWIG,
            "select" => <<<'TWIG'
<twig:e9li:Select id="role" name="role" label="Role" placeholder="Choose" :options="[
    { value: 'admin', label: 'Admin' },
    { value: 'editor', label: 'Editor' }
]" />
TWIG,
            "searchable" => <<<'TWIG'
<twig:e9li:SearchableSelect id="country" name="country" label="Country" :options="countries" />
<twig:e9li:SearchableSelectLive name="country_live" label="Country" :options="countries" />
TWIG,
            "command" => <<<'TWIG'
<twig:e9li:Command id="command">
    <twig:block name="trigger">
        <twig:e9li:Button type="button" data-action="e9li--ux-toolkit--command#open" icon="search">Search</twig:e9li:Button>
    </twig:block>
    <twig:e9li:CommandItem href="/forms" icon="file-text">Open forms</twig:e9li:CommandItem>
</twig:e9li:Command>
TWIG,
            "pickers" => <<<'TWIG'
<twig:e9li:Datepicker id="date" name="date" label="Date" />
<twig:e9li:Timepicker id="time" name="time" label="Time" />
<twig:e9li:ColorPicker id="color" name="color" label="Color" value="#3b82f6" />
TWIG,
            "checks" => <<<'TWIG'
<twig:e9li:Checkbox id="terms" name="terms" label="Accept terms" />
<twig:e9li:Checkbox id="select-all" name="select_all" label="Select all" indeterminate />
<twig:e9li:Radio name="plan" label="Plan" value="pro" :options="[{ value: 'free', label: 'Free' }, { value: 'pro', label: 'Pro' }]" />
<twig:e9li:Switch id="feature" name="feature" label="Enable feature" checked />
TWIG,
            "composer" => <<<'TWIG'
<twig:e9li:Composer name="message" placeholder="Write a message" />
TWIG,
            "richtext" => <<<'TWIG'
<twig:e9li:RichText id="notes" name="notes" label="Notes" value="<p>Start writing.</p>" />
TWIG,
            "files" => <<<'TWIG'
<twig:e9li:FileUpload id="file" name="file" label="Attachment" />
TWIG,
            "modals" => <<<'TWIG'
<twig:e9li:Modal id="invite" title="Invite a teammate">
    <twig:block name="trigger">
        <twig:e9li:Button data-action="e9li--ux-toolkit--dialog#open">Open dialog</twig:e9li:Button>
    </twig:block>
    <p>Native dialog. Escape closes it.</p>
</twig:e9li:Modal>
TWIG,
            "sheet" => <<<'TWIG'
<twig:e9li:Sheet id="filters" title="Filters" placement="right">
    <twig:block name="trigger">
        <twig:e9li:Button data-action="e9li--ux-toolkit--dialog#open" variant="outline">Open sheet</twig:e9li:Button>
    </twig:block>
</twig:e9li:Sheet>
TWIG,
            "dropdown" => <<<'TWIG'
<twig:e9li:Dropdown label="Actions" align="start">
    <twig:e9li:DropdownItem icon="pencil">Edit</twig:e9li:DropdownItem>
    <twig:e9li:DropdownItem icon="trash" danger>Delete</twig:e9li:DropdownItem>
</twig:e9li:Dropdown>
TWIG,
            "tabs" => <<<'TWIG'
<twig:e9li:Tabs active="overview">
    <twig:block name="tabs">
        <twig:e9li:Tab value="overview" active>Overview</twig:e9li:Tab>
        <twig:e9li:Tab value="activity">Activity</twig:e9li:Tab>
    </twig:block>
    <twig:e9li:TabPanel value="overview">Overview panel.</twig:e9li:TabPanel>
    <twig:e9li:TabPanel value="activity">Activity panel.</twig:e9li:TabPanel>
</twig:e9li:Tabs>
TWIG,
            "breadcrumbs" => <<<'TWIG'
<twig:e9li:Breadcrumbs :items="[
    { href: '/', label: 'Home' },
    { label: 'Cards' }
]" />
TWIG,
            "pagination" => <<<'TWIG'
<twig:e9li:Pagination :page="page" :totalPages="5" route="showcase" />
TWIG,
            "nav" => <<<'TWIG'
<twig:e9li:NavLink href="#buttons" icon="check">Buttons</twig:e9li:NavLink>
<twig:e9li:NavGroup label="Settings" icon="folder-settings">
    <twig:e9li:NavLink href="/forms">Forms</twig:e9li:NavLink>
</twig:e9li:NavGroup>
TWIG,
            "table" => <<<'TWIG'
<twig:e9li:Table
    :columns="[
        { key: 'name', label: 'Name' },
        { key: 'role', label: 'Role' }
    ]"
    :rows="[
        { name: 'Jane Cooper', role: 'Admin' }
    ]"
/>
TWIG,
            "section" => <<<'TWIG'
<twig:e9li:SectionPanel title="Personal information" description="Shown on your profile.">
    <twig:e9li:Input id="panel-name" name="panel_name" label="Name" value="Jane Cooper" />
</twig:e9li:SectionPanel>
TWIG,
            "header" => <<<'TWIG'
<twig:e9li:Header title="Team" subtitle="People with access to this workspace." size="sm">
    <twig:block name="actions">
        <twig:e9li:Button size="sm" variant="solid" color="primary">Invite</twig:e9li:Button>
    </twig:block>
</twig:e9li:Header>
TWIG,
            "tokens" => <<<'TWIG'
{# Every design token is a CSS custom property. #}
<div style="background: var(--ui-primary-600)"></div>
<p class="text-ui-text-muted">Secondary text</p>
<span style="border-radius: var(--ui-radius-default)">Rounded</span>
TWIG,
        ];
    }
}
