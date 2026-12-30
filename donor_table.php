<section class="card">

    <div class="table-header">

        <h2>

            Registered Donors (<?= count($rows) ?>)

        </h2>

        <a href="export.php" class="export">

            Export CSV

        </a>

    </div>

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Blood Group</th>
                    <th scope="col">Phone</th>
                    <th scope="col">City</th>
                    <th scope="col">Last Donation</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>

                </tr>

            </thead>

            <tbody>

                <?php if (empty($rows)): ?>

                    <tr>

                        <td colspan="8" class="empty">

                            No donors found

                        </td>

                    </tr>

                <?php endif; ?>

                <?php foreach ($rows as $r): ?>

                    <tr>

                        <td>

                            <?= $r["id"] ?>

                        </td>

                        <td>

                            <?= h($r["name"]) ?>

                        </td>

                        <td>

                            <span class="blood">

                                <?= h($r["blood_group"]) ?>

                            </span>

                        </td>

                        <td>

                            <?= h($r["phone"]) ?>

                        </td>

                        <td>

                            <?= h($r["city"]) ?>

                        </td>

                        <td>

                            <?= h($r["last_donation"]) ?>

                        </td>

                        <td>

                            <?php

                            $status = statusText(
                                $r["last_donation"]
                            );

                            ?>

                            <span class="<?=
                                $status === "Eligible"
                                ? "eligible"
                                : "waiting"
                            ?>">

                                <?= h($status) ?>

                            </span>

                        </td>

                        <td>

                            <a class="edit"
                               href="index.php?edit=<?= $r['id'] ?>">

                                Edit

                            </a>

                            <form action="delete.php"
                                  method="POST"
                                  class="delete-form"
                                  onsubmit="return confirm('Are you sure you want to delete this donor?')">

                                <input type="hidden"
                                       name="id"
                                       value="<?= $r['id'] ?>">

                                <button type="submit"
                                        class="delete">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</section>