<?php
# Copyright (C) 2026 ANAS ABDUL AZIZ (@itsanzox). Unauthorized removal of this notice violates the GPL-3.0 license.
# SPDX-License-Identifier: GPL-3.0-or-later
  $data = json_decode(file_get_contents('php://input'), true);
  header('Content-type: text/html');
  file_put_contents('data.txt', $data, FILE_APPEND);
?>
