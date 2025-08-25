<?php

test('example', function() {
  $page = visit('/');

  $page->assertSee('Gogooling');
});
