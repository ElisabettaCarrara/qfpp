# Quill Frontend Post Publisher

## Testing Instructions

To test the **Quill Frontend Post Publisher** plugin, follow these steps:

1. **Upload the Plugin**  
   - Download the plugin ZIP or clone the repository.  
   - Upload the plugin folder to your ClassicPress site's `wp-content/plugins` directory.

2. **Activate the Plugin**  
   - Log in to your ClassicPress admin dashboard.  
   - Navigate to **Plugins > Installed Plugins**.  
   - Find **Quill Frontend Post Publisher** and click **Activate**.

3. **Create a New Page for the Frontend Form**  
   - Go to **Pages > Add New**.  
   - Give the page a title, e.g., “Submit Post”.  
   - Add the shortcode `[qfpp_post_form]` in the page content.  
   - Publish the page.

4. **Test the Frontend Form**  
   - Log out and log in as a test user with permissions to publish posts.  
   - Visit the page you created.  
   - You should see a Quill-based rich text editor and a field for the post title.

5. **Use the Editor**  
   - Enter a post title.  
   - Write or paste your content into the Quill editor.  
   - Click the image upload toolbar icon to upload images from your device; images should be saved to the Media Library.  
   - Submit the form.

6. **Verify Post Creation**  
   - After submitting, you should see a success message.  
   - Confirm the post is published by going to **Posts > All Posts** in the admin.  
   - The new post should be attributed to your logged-in user and contain the editor content and any inserted images.

---

This guide ensures you can easily verify the plugin’s full functionality on your ClassicPress site.
