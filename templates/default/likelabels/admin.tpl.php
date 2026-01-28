<div class="row">
    <div class="col-md-10 col-md-offset-1">
        <?php echo $this->draw('admin/menu'); ?>
        <h1>Like Labels</h1>
        <div class="explanation">
            <p>
                Customise the labels used for "likes" on your site. By default, Known uses "star/stars" but you can change it to anything you prefer.
            </p>
        </div>
    </div>
</div>
<form action="<?php echo \Idno\Core\Idno::site()->config()->getDisplayURL()?>admin/likelabels/" method="post">
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="form-group">
                <label for="singular">Singular (e.g., "like", "star", "heart")</label>
                <input type="text" class="form-control" name="singular" id="singular" value="<?php echo htmlspecialchars($vars['singular']); ?>" placeholder="like">
            </div>
            <div class="form-group">
                <label for="plural">Plural (e.g., "likes", "stars", "hearts")</label>
                <input type="text" class="form-control" name="plural" id="plural" value="<?php echo htmlspecialchars($vars['plural']); ?>" placeholder="likes">
            </div>
            <p>
                <input type="submit" class="btn btn-primary" value="Save labels"/>
                <?php echo \Idno\Core\Idno::site()->actions()->signForm(\Idno\Core\Idno::site()->config()->getDisplayURL() . 'admin/likelabels/') ?>
            </p>
        </div>
    </div>
</form>
