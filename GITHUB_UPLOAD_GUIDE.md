# GitHub Upload Guide

## Step 1: Create a GitHub Repository

1. Go to [GitHub.com](https://github.com) and sign in
2. Click the **"+"** icon in the top right corner
3. Select **"New repository"**
4. Fill in the details:
   - **Repository name:** `velion-dkn` (or any name you prefer)
   - **Description:** "Knowledge Management System by Disan Basnet"
   - **Visibility:** Choose Public or Private
   - **DO NOT** initialize with README, .gitignore, or license (we already have these)
5. Click **"Create repository"**

## Step 2: Connect and Push Your Code

After creating the repository, GitHub will show you commands. Use these commands in your terminal:

### Option A: If you haven't created the repository yet
```powershell
cd "c:\Users\HITDAHADUR BASNET\Desktop\Project\velion-dkn-main"
git remote add origin https://github.com/YOUR_USERNAME/velion-dkn.git
git branch -M main
git push -u origin main
```

### Option B: If you already created the repository
Replace `YOUR_USERNAME` with your GitHub username and `velion-dkn` with your repository name.

## Step 3: Authentication

When you push, GitHub will ask for authentication. You have two options:

### Option 1: Personal Access Token (Recommended)
1. Go to GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)
2. Click "Generate new token (classic)"
3. Give it a name and select scopes: `repo` (full control of private repositories)
4. Copy the token
5. When prompted for password, paste the token instead

### Option 2: GitHub CLI
Install GitHub CLI and authenticate:
```powershell
gh auth login
```

## Quick Commands Summary

```powershell
# Navigate to your project
cd "c:\Users\HITDAHADUR BASNET\Desktop\Project\velion-dkn-main"

# Add remote (replace with your repository URL)
git remote add origin https://github.com/YOUR_USERNAME/velion-dkn.git

# Push to GitHub
git push -u origin main
```

## Troubleshooting

- **If you get "remote origin already exists":**
  ```powershell
  git remote remove origin
  git remote add origin https://github.com/YOUR_USERNAME/velion-dkn.git
  ```

- **If you need to change the branch name:**
  ```powershell
  git branch -M main
  ```

- **To check your remote:**
  ```powershell
  git remote -v
  ```

## Next Steps After Upload

1. Your code is now on GitHub!
2. You can view it at: `https://github.com/YOUR_USERNAME/velion-dkn`
3. Share the repository link with others
4. Continue making changes and push updates with:
   ```powershell
   git add .
   git commit -m "Your commit message"
   git push
   ```
