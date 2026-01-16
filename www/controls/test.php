<?php $results = $wpdb->get_results( "SELECT * FROM wp_results WHERE event_id = '$event' AND div_id = '$division'" ); ?>
              <form action="" method="post">
                <?php foreach ($results as $entry) { ?>
                  <p>
                    <?php echo $entry_name;?>
                    <input type="hidden" name="entry_id[]" value="<?=$entry->user_id; ?>">
                    <input type="text" name="position[]" value="">
                    <input type="text" name="points[]" value="">             
                  </p>
          <?php    }?>
      <input type="submit" name="submit" value="Save Changes" class="button">
    </form>
<?php
if ( isset( $_POST['submit'] ) ){
    // Iterate over POST values
    foreach ($_POST['entry_id'] as $key => $val) {
        $entry_id = sanitize_text_field($_POST['entry_id'][$key]);
        $position = sanitize_text_field($_POST['position'][$key]);
        $points = sanitize_text_field($_POST['points'][$key]);

        $wpdb->update('wp_results',
           array(
              'position'   => $position,
              'points'   => $points,
           ),
           array(
              'user_id' => $entry_id,
           )
        );

    }
}
?>
