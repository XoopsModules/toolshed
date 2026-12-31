<h2><{$smarty.const._MD_TOOLSHED_TITLE}></h2>
<p><{$smarty.const._MD_TOOLSHED_INTRO}></p>

<table class="table">
    <thead>
    <tr>
        <th><{$smarty.const._MD_TOOLSHED_TOOL}></th>
        <th><{$smarty.const._MD_TOOLSHED_OWNER}></th>
        <th><{$smarty.const._MD_TOOLSHED_STATE}></th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <{foreach $tools as $tool}>
        <tr>
            <td><{$tool->name|escape}></td>
            <td><{$tool->ownerId|member}></td>
            <td>
                <{if $tool->isFree()}>
                    <{$smarty.const._MD_TOOLSHED_FREE}>
                <{else}>
                    <{$smarty.const._MD_TOOLSHED_LENT|sprintf:($tool->borrowerId|member):($tool->dueAt|day)}>
                <{/if}>
            </td>
            <td>
                <{if $tool->canGoTo($me) || $tool->isWith($me)}>
                    <form method="post" action="index.php">
                        <{securityToken}>
                        <input type="hidden" name="id" value="<{$tool->id}>">
                        <{if $tool->canGoTo($me)}>
                            <button class="btn btn-primary btn-sm" name="action" value="borrow"><{$smarty.const._MD_TOOLSHED_BORROW}></button>
                        <{else}>
                            <button class="btn btn-secondary btn-sm" name="action" value="giveback"><{$smarty.const._MD_TOOLSHED_GIVEBACK}></button>
                        <{/if}>
                    </form>
                <{/if}>
            </td>
        </tr>
    <{/foreach}>
    </tbody>
</table>

<{if $me}>
    <form method="post" action="index.php">
        <{securityToken}>
        <label class="form-label" for="toolshed-name"><{$smarty.const._MD_TOOLSHED_OFFER_NAME}></label>
        <div class="input-group">
            <input class="form-control" id="toolshed-name" name="name" maxlength="100" required>
            <button class="btn btn-primary" name="action" value="offer"><{$smarty.const._MD_TOOLSHED_OFFER}></button>
        </div>
    </form>
<{/if}>
