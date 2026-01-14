# Complete GitHub Upload Guide for Beginners
## Step-by-Step Instructions by Disan Basnet

---

## PART 1: Creating Your GitHub Account (If You Don't Have One)

### Step 1.1: Sign Up for GitHub
1. Open your web browser
2. Go to: **https://github.com**
3. Click the **"Sign up"** button (top right corner)
4. Enter your details:
   - **Username:** Choose a unique username (e.g., "disanbasnet" or "disan-basnet")
   - **Email:** Your email address
   - **Password:** Create a strong password
5. Solve the puzzle/verification
6. Click **"Create account"**
7. Verify your email address (check your inbox)

---

## PART 2: Creating a New Repository on GitHub

### Step 2.1: Navigate to Create Repository
1. After logging into GitHub, you'll see your dashboard
2. Look at the **top right corner** - you'll see a **"+" icon** (plus sign)
3. Click the **"+" icon**
4. A dropdown menu will appear
5. Click **"New repository"** from the dropdown

### Step 2.2: Fill in Repository Details
You'll see a form with several fields:

1. **Repository name:**
   - Type: `velion-dkn` (or any name you like, no spaces)
   - Example: `velion-dkn`, `knowledge-management`, `my-first-project`

2. **Description (Optional):**
   - Type: `Knowledge Management System by Disan Basnet`
   - This helps others understand what your project is about

3. **Visibility:**
   - **Public:** Anyone on the internet can see your code (recommended for learning)
   - **Private:** Only you (and people you invite) can see it
   - Choose **Public** for your first time (it's free)

4. **IMPORTANT - DO NOT CHECK THESE BOXES:**
   - ❌ **DO NOT** check "Add a README file" (we already have one)
   - ❌ **DO NOT** check "Add .gitignore" (we already have one)
   - ❌ **DO NOT** check "Choose a license" (unless you want to add one later)

5. **Click the green button:** **"Create repository"**

### Step 2.3: Copy Your Repository URL
After creating the repository, GitHub will show you a page with instructions.

**You'll see something like:**
```
https://github.com/YOUR_USERNAME/velion-dkn.git
```

**IMPORTANT:** Copy this URL! You'll need it in the next steps.

---

## PART 3: Connecting Your Local Code to GitHub

### Step 3.1: Open PowerShell/Terminal
1. Press **Windows Key + X**
2. Click **"Windows PowerShell"** or **"Terminal"**
3. A black/blue window will open - this is your command line

### Step 3.2: Navigate to Your Project Folder
Type this command and press **Enter**:

```powershell
cd "c:\Users\HITDAHADUR BASNET\Desktop\Project\velion-dkn-main"
```

**What this does:** This changes your current directory to your project folder.

**Expected result:** Your prompt should show the folder path.

### Step 3.3: Check Git Status (Optional but Good Practice)
Type this and press **Enter**:

```powershell
git status
```

**Expected result:** You should see "On branch master" or "On branch main" and "nothing to commit, working tree clean"

### Step 3.4: Add GitHub as Remote Repository
Type this command (replace `YOUR_USERNAME` with your actual GitHub username):

```powershell
git remote add origin https://github.com/YOUR_USERNAME/velion-dkn.git
```

**Example:** If your username is "disanbasnet", the command would be:
```powershell
git remote add origin https://github.com/disanbasnet/velion-dkn.git
```

**What this does:** This tells Git where to send your code when you push.

**Expected result:** No error message (silent success)

### Step 3.5: Rename Branch to Main (If Needed)
Type this and press **Enter**:

```powershell
git branch -M main
```

**What this does:** GitHub uses "main" as the default branch name, so we rename our branch to match.

**Expected result:** No error message

---

## PART 4: Pushing Your Code to GitHub

### Step 4.1: Push Your Code
Type this command and press **Enter**:

```powershell
git push -u origin main
```

**What this does:** This uploads all your code to GitHub.

### Step 4.2: Authentication - First Time Push
When you press Enter, one of these will happen:

#### Scenario A: GitHub Login Window Opens
1. A browser window will open
2. Sign in to GitHub if prompted
3. Authorize the connection
4. Return to PowerShell - the upload should continue

#### Scenario B: Username/Password Prompt in PowerShell
You'll see prompts like:
```
Username for 'https://github.com': 
Password for 'https://github.com':
```

**For Username:** Type your GitHub username and press Enter

**For Password:** You CANNOT use your regular GitHub password! You need a **Personal Access Token**.

---

## PART 5: Creating a Personal Access Token (For Password)

### Step 5.1: Generate Token on GitHub
1. Go to **https://github.com** in your browser
2. Click your **profile picture** (top right)
3. Click **"Settings"**
4. Scroll down in the left sidebar
5. Click **"Developer settings"** (at the bottom)
6. Click **"Personal access tokens"**
7. Click **"Tokens (classic)"**
8. Click the green button: **"Generate new token"**
9. Click **"Generate new token (classic)"**

### Step 5.2: Configure Your Token
1. **Note:** Give it a name like "My First Upload" or "velion-dkn-upload"
2. **Expiration:** Choose "90 days" or "No expiration" (for convenience)
3. **Select scopes:** Check the box for **"repo"** (this gives full access to repositories)
   - This will automatically check all sub-options under "repo"
4. Scroll down and click **"Generate token"** (green button)

### Step 5.3: Copy Your Token
**⚠️ IMPORTANT:** GitHub will show your token ONCE. Copy it immediately!

1. You'll see a long string of letters and numbers
2. Click the **copy icon** (two squares) next to the token
3. **Save it somewhere safe** (like a text file) - you'll need it

**Example token looks like:** `ghp_1234567890abcdefghijklmnopqrstuvwxyz123456`

### Step 5.4: Use Token as Password
1. Go back to your PowerShell window
2. When it asks for **Password**, paste your token (right-click to paste in PowerShell)
3. Press **Enter**

**Note:** When you type/paste the password, you won't see anything appear (this is normal for security)

---

## PART 6: Verifying Your Upload

### Step 6.1: Check PowerShell Output
After entering your token, you should see something like:

```
Enumerating objects: 197, done.
Counting objects: 100% (197/197), done.
Delta compression using up to 8 threads
Compressing objects: 100% (xxx/xxx), done.
Writing objects: 100% (xxx/xxx), done.
To https://github.com/YOUR_USERNAME/velion-dkn.git
 * [new branch]      main -> main
Branch 'main' set up to track 'remote origin/main'.
```

**This means SUCCESS!** ✅

### Step 6.2: View Your Code on GitHub
1. Open your browser
2. Go to: `https://github.com/YOUR_USERNAME/velion-dkn`
   (Replace YOUR_USERNAME with your actual username)
3. You should see all your files!
4. Click on files to view them
5. You'll see your README.md with your name "Disan Basnet"

---

## PART 7: Troubleshooting Common Issues

### Issue 1: "remote origin already exists"
**Solution:**
```powershell
git remote remove origin
git remote add origin https://github.com/YOUR_USERNAME/velion-dkn.git
```

### Issue 2: "Authentication failed"
**Solution:**
- Make sure you're using a Personal Access Token, not your password
- Check that the token has "repo" scope
- Try generating a new token

### Issue 3: "Permission denied"
**Solution:**
- Verify your GitHub username is correct
- Make sure the repository name matches exactly
- Check that you have access to the repository

### Issue 4: "fatal: not a git repository"
**Solution:**
- Make sure you're in the correct folder
- Run: `cd "c:\Users\HITDAHADUR BASNET\Desktop\Project\velion-dkn-main"`
- Then try your commands again

### Issue 5: Can't paste in PowerShell
**Solution:**
- Right-click in the PowerShell window to paste
- Or use: `Shift + Insert` to paste

---

## PART 8: Making Future Updates

After your first upload, making updates is easier:

1. **Make changes to your code** (edit files, add new files, etc.)

2. **Stage your changes:**
   ```powershell
   git add .
   ```

3. **Commit your changes:**
   ```powershell
   git commit -m "Description of what you changed"
   ```
   Example: `git commit -m "Added new feature"`

4. **Push to GitHub:**
   ```powershell
   git push
   ```
   (No need for `-u origin main` after the first time)

---

## Quick Command Reference

```powershell
# Navigate to project
cd "c:\Users\HITDAHADUR BASNET\Desktop\Project\velion-dkn-main"

# Check status
git status

# Add remote (only once)
git remote add origin https://github.com/YOUR_USERNAME/velion-dkn.git

# Rename branch
git branch -M main

# Push to GitHub (first time)
git push -u origin main

# Future updates
git add .
git commit -m "Your message"
git push
```

---

## Need Help?

If you get stuck at any step:
1. Read the error message carefully
2. Check this guide again
3. Make sure you followed each step exactly
4. Common mistakes:
   - Wrong username in the URL
   - Using password instead of token
   - Not being in the correct folder
   - Typos in commands

---

**Good luck with your first GitHub upload! 🚀**

*Guide created for Disan Basnet*
