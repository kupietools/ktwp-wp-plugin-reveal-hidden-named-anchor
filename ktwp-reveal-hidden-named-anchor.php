<?php
/**
 * Plugin Name: KupieTools Reveal Hidden Named Anchors
 * Description: Adds ability to automatically reveal named anchors even if hidden in <details> disclosure elements. More to come, maybe.
 * Version: 1.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/* add script so #abc in URL opens all enclosing <details> elements for <a name="abc"> */
function reveal_named_anchor_script() {
    if ( ! is_admin() ) { /* don't run on admin screens */
        ?>
        <script>
           window.addEventListener("load", function() {
              //  console.log("Reveal Named Anchor script loaded."); // Debugging message

                // Get the hash from the URL (if any).
                const hash = window.location.hash;

                // Proceed only if a hash is present.
                if (hash) {
                  //  console.log("Found hash in URL:", hash); // Debugging message

                    // Remove the '#' at the start of the hash to get the name.
                    const anchorName = hash.substring(1);

                    // Find the <a> element with a matching name attribute.
                    const targetAnchor = document.querySelector(`a[name="${anchorName}"]`);

                    if (targetAnchor) {
                       // console.log("Found target anchor:", targetAnchor); // Debugging message

                        // Traverse up the DOM to find all enclosing <details> elements.
                        let parentElement = targetAnchor.parentElement;

                        while (parentElement) {
                            if (parentElement.tagName === 'DETAILS') {
                               // console.log("Opening <details>:", parentElement); // Debugging message
                                // Open the <details> element.
                                parentElement.open = true;
                            }
                            parentElement = parentElement.parentElement;
                        }

                        // Scroll into view for better user experience.
                      //  console.log("Scrolling to target anchor.");
                        targetAnchor.scrollIntoView({ behavior: "smooth" });
						window.scrollBy(0,-160);
                    } else {
                       // console.log("No <a name='...' /> element found for hash:", hash); // Debugging message
                    }
                } else {
                  //  console.log("No hash in URL. Script does nothing."); // Debugging message
                }
            });
        </script>
        <?php
    }
}
add_action( 'wp_footer', 'reveal_named_anchor_script' );