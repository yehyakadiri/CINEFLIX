<!DOCTYPE html> 
<html lang="en"> 
 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Movie Filter</title> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
      <link rel="stylesheet" href="css/filterform.css">
</head> 
 
<body> 
    <!-- Filter Form Overlay -->
    <div class="filter-overlay" id="filterOverlay">
        <div class="filter-container">
            <button class="close-filter" onclick="hideFilterForm()">&times;</button>
            <h2>FILTER MOVIES</h2>
            <form action="movies_filter.php" method="POST">
                <div class="filter-group">
                    <label>Genres:</label>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" name="genre[]" value="drama" id="drama">
                            <label for="drama">Drama</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="genre[]" value="comedy" id="comedy">
                            <label for="comedy">Comedy</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="genre[]" value="horror" id="horror">
                            <label for="horror">Horror</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="genre[]" value="action" id="action">
                            <label for="action">Action</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="genre[]" value="animation" id="animation">
                            <label for="animation">Animation</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="genre[]" value="sci-fi" id="sci-fi">
                            <label for="sci-fi">Sci-Fi</label>
                        </div>
                    </div>
                </div>

                <div class="filter-group">
                    <label for="maxPrice">Maximum Price:</label>
                    <input type="number" id="maxPrice" name="maxPrice" placeholder="Enter maximum price" min="1">
                </div>

                <div class="filter-group">
                    <label for="displayHours">Display Time:</label>
                    <select id="displayHours" name="displayHours">
                        <option value="any">Any Time</option>
                        <option value="before_4">Before 4pm</option>
                        <option value="after_4">After 4pm</option>
                        <option value="before_9">Before 9pm</option>
                        <option value="after_9">After 9pm</option>
                    </select>
                </div>

                <button type="submit" class="filter-btn">Apply Filters</button>
            </form>
        </div>
    </div>

    
    <script>
        // Function to show the filter form
        function showFilterForm() {
            document.getElementById('filterOverlay').style.display = 'flex';
        }

        // Function to hide the filter form
        function hideFilterForm() {
            document.getElementById('filterOverlay').style.display = 'none';
        }

        // Close the filter form when clicking outside of it
        document.getElementById('filterOverlay').addEventListener('click', function(event) {
            if (event.target === this) {
                hideFilterForm();
            }
        });

        // Close the filter form when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                hideFilterForm();
            }
        });
    </script>
</body> 
 
</html> 