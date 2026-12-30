<section class="card">

    <h2>

        <?= $id ? "Edit Donor" : "Add New Donor" ?>

    </h2>

    <form action="save.php"
          method="POST"
          id="donorForm">

        <input type="hidden"
               name="id"
               value="<?= (int)$id ?>">

        <div class="grid">

            <div>

                <label for="name">
                    Donor Name
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       placeholder="Enter full name"
                       maxlength="100"
                       value="<?= h($name) ?>"
                       required>

            </div>

            <div>

                <label for="blood">
                    Blood Group
                </label>

                <select name="blood_group"
                        id="blood"
                        required>

                    <option value="">
                        Select Blood Group
                    </option>

                    <?php foreach ($groups as $g): ?>

                        <option value="<?= $g ?>"
                            <?= $blood === $g
                            ? "selected" : "" ?>>

                            <?= $g ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div>

                <label for="phone">
                    Phone Number (03XXXXXXXXX)
                </label>

                <input type="tel"
                       name="phone"
                       id="phone"
                       pattern="03[0-9]{9}"
                       maxlength="11"
                       placeholder="03001234567"
                       value="<?= h($phone) ?>"
                       required>

            </div>

            <div>

                <label for="city">
                    City
                </label>

                <input type="text"
                       name="city"
                       id="city"
                       maxlength="80"
                       placeholder="Enter city"
                       value="<?= h($city) ?>"
                       required>

            </div>

            <div>

                <label for="date">
                    Last Donation Date
                </label>

                <input type="date"
                       name="last_donation"
                       id="date"
                       min="1000-01-01"
                       max="<?= $today ?>"
                       value="<?= h($date) ?>"
                       required>

            </div>

        </div>

        <button type="submit" class="save">

            <?= $id ? "Update Donor" : "Add Donor" ?>

        </button>

        <?php if ($id): ?>

            <a href="index.php" class="cancel">

                Cancel

            </a>

        <?php endif; ?>

    </form>

</section>