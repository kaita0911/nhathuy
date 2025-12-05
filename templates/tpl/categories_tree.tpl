{assign var="level" value=$level|default:1}
<ul class="level_{$level}">
    {foreach from=$categories item=cat}
    <li class="{if $cat.children|@count > 0}has-sub{/if}">
        <a class="hover" href="{$web_base_url}/{$cat.unique_key}"><i class="fa-solid fa-angle-right"></i>{$cat.name_detail}</a>
        {if isset($cat.children) && $cat.children|@count > 0}
        {include file='categories_tree.tpl' categories=$cat.children level=$level+1}
        <i class="fa-solid fa-angle-down"></i>
        {/if}
    </li>
    {/foreach}
</ul>